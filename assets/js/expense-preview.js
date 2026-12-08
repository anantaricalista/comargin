(function () {
    'use strict';

    window.createExpensePreview = function (container) {
        var image = container.querySelector('.cm-preview-image');
        var documentPreview = container.querySelector('.cm-preview-document');
        var nativePdf = container.querySelector('.cm-preview-native-pdf');
        var canvas = container.querySelector('.cm-preview-canvas');
        var previous = container.querySelector('.cm-preview-previous');
        var next = container.querySelector('.cm-preview-next');
        var pageLabel = container.querySelector('.cm-preview-page-number');
        var message = container.querySelector('.cm-preview-message');
        var request, objectUrl, pdfDocument, renderTask, pageNumber;

        function clear() {
            if (request) request.abort();
            request = null;
            if (renderTask) renderTask.cancel();
            renderTask = null;
            if (pdfDocument) pdfDocument.destroy();
            pdfDocument = null;
            image.hidden = true;
            image.removeAttribute('src');
            documentPreview.hidden = true;
            nativePdf.hidden = true;
            nativePdf.removeAttribute('src');
            canvas.width = canvas.height = 0;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        function showError(text) {
            documentPreview.hidden = true;
            nativePdf.hidden = true;
            image.hidden = true;
            message.textContent = text;
            message.hidden = false;
        }

        image.addEventListener('error', function () {
            showError('Gambar tidak dapat ditampilkan. Coba unduh file.');
        });

        nativePdf.addEventListener('error', function () {
            showError('Browser tidak dapat menampilkan dokumen ini. Unduh PDF untuk membukanya.');
        });

        function showNativePdf(blob, currentRequest) {
            if (request !== currentRequest) return;
            objectUrl = URL.createObjectURL(blob);
            message.hidden = true;
            nativePdf.src = objectUrl;
            nativePdf.hidden = false;
        }

        function renderPage(number, currentRequest) {
            previous.disabled = next.disabled = true;
            pdfDocument.getPage(number).then(function (page) {
                if (request !== currentRequest) return;
                var base = page.getViewport({ scale: 1 });
                var scale = Math.min(1.5, 1200 / base.width, 4000 / base.height);
                var viewport = page.getViewport({ scale: scale });
                canvas.width = Math.ceil(viewport.width);
                canvas.height = Math.ceil(viewport.height);
                renderTask = page.render({ canvasContext: canvas.getContext('2d'), viewport: viewport });
                return renderTask.promise.then(function () {
                    if (request !== currentRequest) return;
                    renderTask = null;
                    pageNumber = number;
                    pageLabel.textContent = 'Halaman ' + number + ' dari ' + pdfDocument.numPages;
                    previous.disabled = number <= 1;
                    next.disabled = number >= pdfDocument.numPages;
                    message.hidden = true;
                    documentPreview.hidden = false;
                });
            }).catch(function (error) {
                if (request !== currentRequest || error.name === 'RenderingCancelledException') return;
                showError('Dokumen tidak dapat ditampilkan. Coba unduh file.');
            });
        }

        previous.addEventListener('click', function () {
            if (pdfDocument && pageNumber > 1) renderPage(pageNumber - 1, request);
        });
        next.addEventListener('click', function () {
            if (pdfDocument && pageNumber < pdfDocument.numPages) renderPage(pageNumber + 1, request);
        });

        function load(url) {
            clear();
            message.textContent = 'Memuat pratinjau...';
            message.hidden = false;
            request = new AbortController();
            var currentRequest = request;
            fetch(url, { credentials: 'same-origin', signal: currentRequest.signal })
                .then(function (response) {
                    var type = (response.headers.get('content-type') || '').split(';')[0].trim();
                    if (!response.ok) {
                        throw new Error('Server gagal membuat pratinjau (HTTP ' + response.status + ').');
                    }
                    if (['image/jpeg', 'image/png', 'application/pdf'].indexOf(type) === -1) {
                        throw new Error('Server tidak mengirim PDF atau gambar yang didukung.');
                    }
                    return response.blob().then(function (blob) { return { blob: blob, type: type }; });
                })
                .then(function (result) {
                    if (request !== currentRequest) return;
                    if (result.type === 'application/pdf') {
                        return Promise.all([
                            import('https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs'),
                            result.blob.arrayBuffer()
                        ]).then(function (values) {
                            if (request !== currentRequest) return;
                            var pdfjs = values[0];
                            pdfjs.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';
                            return pdfjs.getDocument({ data: values[1], isEvalSupported: false }).promise.then(function (document) {
                                if (request !== currentRequest) { document.destroy(); return; }
                                pdfDocument = document;
                                renderPage(1, currentRequest);
                            });
                        }).catch(function (error) {
                            if (request !== currentRequest || error.name === 'AbortError') return;
                            showNativePdf(result.blob, currentRequest);
                        });
                    }
                    objectUrl = URL.createObjectURL(result.blob);
                    message.hidden = true;
                    image.src = objectUrl;
                    image.hidden = false;
                })
                .catch(function (error) {
                    if (error.name === 'AbortError' || request !== currentRequest) return;
                    showError(error.message || 'Koneksi ke server gagal. Periksa jaringan lalu coba kembali.');
                });
        }

        return { load: load, clear: clear };
    };
}());
