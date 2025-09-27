// JavaScript para la funcionalidad del botón de compartir
document.addEventListener('DOMContentLoaded', function () {
    const shareButton = document.querySelector('.button.button-share'); // Selector updated to match existing button
    const fallbackModal = document.getElementById('wptt-share-fallback-modal');
    const closeFallbackModalButton = document.getElementById('wptt-close-fallback-modal');
    const copyLinkButton = document.getElementById('wptt-copy-link-button');

    if (shareButton) {
        const groupURL = shareButton.dataset.groupUrl;
        const groupTitle = shareButton.dataset.groupTitle;

        shareButton.addEventListener('click', function (event) {
            event.preventDefault();

            if (navigator.share) {
                navigator.share({
                    title: groupTitle,
                    text: `Echa un vistazo a este grupo: ${groupTitle}`,
                    url: groupURL,
                })
                    .then(() => console.log('Contenido compartido con éxito'))
                    .catch((error) => {
                        console.error('Error al compartir:', error);
                        // Opcional: mostrar el modal de fallback si navigator.share falla
                        if (fallbackModal) {
                            fallbackModal.style.display = 'block';
                        }
                    });
            } else {
                // Mostrar el modal de fallback si navigator.share no está disponible
                if (fallbackModal) {
                    fallbackModal.style.display = 'block';
                    populateFallbackLinks(groupURL, groupTitle);
                } else {
                    alert('La función de compartir no está disponible en tu navegador. Intenta copiar el enlace manualmente.');
                }
            }
        });
    }

    if (closeFallbackModalButton && fallbackModal) {
        closeFallbackModalButton.addEventListener('click', function () {
            fallbackModal.style.display = 'none';
        });
        // Cerrar también si se hace clic fuera del contenido del modal
        window.addEventListener('click', function (event) {
            if (event.target === fallbackModal) {
                fallbackModal.style.display = 'none';
            }
        });
    }

    if (copyLinkButton) {
        copyLinkButton.addEventListener('click', function (event) {
            event.preventDefault();
            const urlToCopy = this.dataset.url;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(urlToCopy)
                    .then(() => {
                        alert('Enlace copiado al portapapeles');
                        if (fallbackModal) {
                            // fallbackModal.style.display = 'none'; // Opcional: cerrar modal tras copiar
                        }
                    })
                    .catch(err => {
                        console.error('Error al copiar al portapapeles:', err);
                        alert('No se pudo copiar el enlace. Inténtalo manualmente.');
                    });
            } else {
                // Fallback para navegadores muy antiguos sin navigator.clipboard
                try {
                    const textArea = document.createElement("textarea");
                    textArea.value = urlToCopy;
                    textArea.style.position = "fixed"; // Evitar scroll
                    textArea.style.opacity = 0;
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    alert('Enlace copiado al portapapeles (método alternativo).');
                } catch (e) {
                    alert('No se pudo copiar el enlace. Por favor, cópialo manualmente.');
                    console.error('Error al copiar con execCommand:', e);
                }
            }
        });
    }

    function populateFallbackLinks(url, title) {
        const encodedURL = encodeURIComponent(url);
        const encodedTitle = encodeURIComponent(title);

        const whatsappLink = document.getElementById('wptt-share-whatsapp');
        const telegramLink = document.getElementById('wptt-share-telegram');
        const twitterLink = document.getElementById('wptt-share-twitter');
        const facebookLink = document.getElementById('wptt-share-facebook');
        const copyBtn = document.getElementById('wptt-copy-link-button');

        if (whatsappLink) {
            whatsappLink.href = `whatsapp://send?text=${encodedTitle}%20${encodedURL}`;
        }
        if (telegramLink) {
            telegramLink.href = `tg://msg_url?url=${encodedURL}&text=${encodedTitle}`;
        }
        if (twitterLink) {
            twitterLink.href = `https://twitter.com/intent/tweet?url=${encodedURL}&text=${encodedTitle}`;
        }
        if (facebookLink) {
            facebookLink.href = `https://www.facebook.com/sharer/sharer.php?u=${encodedURL}`;
        }
        if (copyBtn) {
            copyBtn.dataset.url = url;
        }
    }
});
