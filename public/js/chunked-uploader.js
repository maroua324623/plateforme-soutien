/**
 * ChunkedUploader
 * Découpe un fichier en morceaux et les envoie séquentiellement à un
 * endpoint Laravel (ChunkedUploadController@uploadChunk), pour éviter les
 * timeouts serveur sur les gros fichiers / connexions lentes.
 *
 * Usage :
 *   const uploader = new ChunkedUploader({
 *     file: document.querySelector('#video_file').files[0],
 *     uploadUrl: '/professeur/videos/chunk-upload',
 *     csrfToken: document.querySelector('meta[name="csrf-token"]').content,
 *     onProgress: (percent) => console.log(percent + '%'),
 *     onError: (message) => alert(message),
 *   });
 *   const finalPath = await uploader.start();
 *   // finalPath = "videos/xxxxxxxx-xxxx-....mp4" à injecter dans le formulaire
 */
class ChunkedUploader {
    constructor({ file, chunkSize = 5 * 1024 * 1024, uploadUrl, csrfToken, onProgress, onError }) {
        this.file = file;
        this.chunkSize = chunkSize;
        this.uploadUrl = uploadUrl;
        this.csrfToken = csrfToken;
        this.onProgress = onProgress || function () { };
        this.onError = onError || function () { };
        this.uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
        this.totalChunks = Math.max(1, Math.ceil(file.size / chunkSize));
    }

    async start() {
        for (let index = 0; index < this.totalChunks; index++) {
            const start = index * this.chunkSize;
            const end = Math.min(start + this.chunkSize, this.file.size);
            const chunk = this.file.slice(start, end);

            const formData = new FormData();
            formData.append('upload_id', this.uploadId);
            formData.append('chunk_index', String(index));
            formData.append('total_chunks', String(this.totalChunks));
            formData.append('original_name', this.file.name);
            formData.append('chunk', chunk, this.file.name);

            let response;
            try {
                response = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': this.csrfToken },
                    body: formData,
                });
            } catch (networkError) {
                this.onError(`Erreur réseau sur le morceau ${index + 1}/${this.totalChunks}. Nouvel essai possible.`);
                throw networkError;
            }

            if (!response.ok) {
                this.onError(`Le serveur a refusé le morceau ${index + 1}/${this.totalChunks} (HTTP ${response.status}).`);
                throw new Error('Échec upload chunk ' + index);
            }

            const data = await response.json();

            if (!data.success) {
                this.onError(data.message || 'Erreur inconnue pendant l\'upload de la vidéo.');
                throw new Error(data.message || 'Chunk upload failed');
            }

            this.onProgress(Math.round(((index + 1) / this.totalChunks) * 100));

            if (data.done) {
                return data.path;
            }
        }
    }
}

/**
 * Exemple d'intégration avec un formulaire Blade classique :
 * remplace la soumission native par un envoi en 2 temps (chunks puis
 * formulaire final contenant le chemin déjà stocké côté serveur).
 *
 * HTML attendu :
 * <form id="video-form">
 *   <input type="text" name="title" required>
 *   <textarea name="description"></textarea>
 *   <select name="level_id">...</select>
 *   <select name="stream_id">...</select>
 *   <input type="file" id="video_file" accept="video/mp4,video/quicktime,video/x-msvideo" required>
 *   <progress id="upload-progress" value="0" max="100"></progress>
 *   <button type="submit">Publier</button>
 * </form>
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('video-form');
    if (!form) return;

    const progressBar = document.getElementById('upload-progress');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const fileInput = document.getElementById('video_file');
        const file = fileInput.files[0];
        if (!file) return;

        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.textContent = 'Envoi en cours...';

        try {
            const uploader = new ChunkedUploader({
                file,
                uploadUrl: form.dataset.chunkUrl, // ex: data-chunk-url="/professeur/videos/chunk-upload"
                csrfToken,
                onProgress: (percent) => {
                    if (progressBar) progressBar.value = percent;
                    submitButton.textContent = `Envoi en cours... ${percent}%`;
                },
                onError: (message) => alert(message),
            });

            const finalPath = await uploader.start();

            // On envoie maintenant le reste du formulaire, plus le chemin déjà stocké
            const finalFormData = new FormData(form);
            finalFormData.delete('video_file'); // le fichier brut n'est plus nécessaire
            finalFormData.append('video_path', finalPath);

            const finalResponse = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                body: finalFormData,
            });

            if (finalResponse.redirected) {
                window.location.href = finalResponse.url;
            } else if (finalResponse.ok) {
                window.location.reload();
            } else {
                alert("La vidéo a été uploadée mais l'enregistrement a échoué. Contactez le support.");
            }
        } catch (err) {
            console.error(err);
            submitButton.disabled = false;
            submitButton.textContent = 'Publier';
        }
    });
});
