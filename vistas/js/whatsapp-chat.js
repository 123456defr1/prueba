/**
 * WhatsApp Chat - JavaScript
 * Sistema de chat en tiempo real tipo WhatsApp
 */

const WhatsAppChat = (function () {
    // Variables globales
    let usuarioId = null;
    let conversaciones = [];
    let conversacionActual = null;
    let mensajes = [];
    let ultimoMensajeId = 0;
    let pollingInterval = null;
    let searchTimeout = null;
    let notificationSound = null;

    // Elementos del DOM
    let DOM = {};

    /**
     * Inicializar la aplicación
     */
    function init(userId) {
        usuarioId = userId;
        cacheDOMElements();
        setupEventListeners();
        loadConversations();
        startPolling();
        setupNotificationSound();

        console.log('WhatsApp Chat inicializado para usuario:', usuarioId);
    }

    /**
     * Cachear elementos del DOM
     */
    function cacheDOMElements() {
        DOM = {
            // Sidebar
            conversationsList: document.getElementById('conversationsList'),
            searchInput: document.getElementById('searchInput'),
            btnRefresh: document.getElementById('btnRefresh'),
            chatSidebar: document.getElementById('chatSidebar'),

            // Chat Area
            chatArea: document.getElementById('chatArea'),
            emptyChatState: document.getElementById('emptyChatState'),
            activeChat: document.getElementById('activeChat'),

            // Chat Header
            backBtn: document.getElementById('backBtn'),
            chatAvatar: document.getElementById('chatAvatar'),
            chatAvatarText: document.getElementById('chatAvatarText'),
            chatTitle: document.getElementById('chatTitle'),
            chatSubtitle: document.getElementById('chatSubtitle'),
            chatStatus: document.getElementById('chatStatus'),
            typingIndicator: document.getElementById('typingIndicator'),

            // Mensajes
            messagesContainer: document.getElementById('messagesContainer'),
            messageInput: document.getElementById('messageInput'),
            sendBtn: document.getElementById('sendBtn'),

            // Toast
            notificationToast: document.getElementById('notificationToast'),
            toastBody: document.getElementById('toastBody')
        };
    }

    /**
     * Configurar event listeners
     */
    function setupEventListeners() {
        // Búsqueda
        DOM.searchInput.addEventListener('input', handleSearch);

        // Refresh
        DOM.btnRefresh.addEventListener('click', () => {
            loadConversations();
            showTemporaryMessage('Conversaciones actualizadas');
        });

        // Enviar mensaje
        DOM.sendBtn.addEventListener('click', sendMessage);
        DOM.messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // Volver (móvil)
        DOM.backBtn.addEventListener('click', () => {
            DOM.chatSidebar.classList.remove('hidden');
            closeChat();
        });

        // Indicador de escritura (opcional)
        let typingTimer;
        DOM.messageInput.addEventListener('input', () => {
            clearTimeout(typingTimer);
            // typingTimer = setTimeout(() => updateTypingStatus(false), 1000);
            // updateTypingStatus(true);
        });
    }

    /**
     * Cargar configuraciones de sonido
     */
    function setupNotificationSound() {
        // Sonido simple de notificación (base64 embedded)
        notificationSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBzOU2fPGcyIFKoDN8dmKOQgSabPs5qBRChFiuOzpn1UOElS179+cTgcWZLrp66ZUBQ==');
        notificationSound.volume = 0.3;
    }

    /**
     * Cargar lista de conversaciones
     */
    async function loadConversations() {
        try {
            const response = await fetch('../api/chat_api.php?action=obtener_conversaciones');
            const data = await response.json();

            if (data.success) {
                conversaciones = data.conversaciones;
                renderConversations(conversaciones);
            } else {
                showError('No se pudieron cargar las conversaciones');
            }
        } catch (error) {
            console.error('Error al cargar conversaciones:', error);
            showError('Error de conexión');
        }
    }

    /**
     * Renderizar lista de conversaciones
     */
    function renderConversations(convs) {
        if (!convs || convs.length === 0) {
            DOM.conversationsList.innerHTML = `
                <div class="no-messages">
                    <i class="bi bi-chat-square-text"></i>
                    <p class="mb-0">No tienes conversaciones</p>
                    <small>Las conversaciones aparecerán aquí</small>
                </div>
            `;
            return;
        }

        DOM.conversationsList.innerHTML = convs.map(conv => {
            const inicial = conv.titulo ? conv.titulo.charAt(0).toUpperCase() : '?';
            const tiempo = formatTime(conv.fecha_ultimo_mensaje || conv.fecha_actualizacion);
            const preview = conv.ultimo_mensaje ? truncate(conv.ultimo_mensaje, 40) : 'Sin mensajes';
            const active = conversacionActual && conversacionActual.idconversacion == conv.idconversacion ? 'active' : '';

            let badge = '';
            if (conv.tipo === 'campamento') badge = '<span class="conv-type-badge">Campamento</span>';
            if (conv.tipo === 'convencion') badge = '<span class="conv-type-badge">Convención</span>';

            return `
                <div class="conversation-item ${active}" data-id="${conv.idconversacion}" onclick="WhatsAppChat.selectConversation(${conv.idconversacion})">
                    <div class="conv-avatar">
                        <span>${inicial}</span>
                    </div>
                    <div class="conv-info">
                        <div class="conv-header">
                            <div>
                                <span class="conv-name">${escapeHtml(conv.titulo)}</span>
                                ${badge}
                            </div>
                            <span class="conv-time">${tiempo}</span>
                        </div>
                        <div class="conv-preview">
                            <span class="conv-last-message">${escapeHtml(preview)}</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    /**
     * Seleccionar una conversación
     */
    async function selectConversation(idconversacion) {
        const conv = conversaciones.find(c => c.idconversacion == idconversacion);
        if (!conv) return;

        conversacionActual = conv;

        // Actualizar UI
        DOM.emptyChatState.classList.add('d-none');
        DOM.activeChat.classList.remove('d-none');

        // Header del chat
        const inicial = conv.titulo.charAt(0).toUpperCase();
        DOM.chatAvatarText.textContent = inicial;
        DOM.chatTitle.textContent = conv.titulo;

        // Subtitle
        let subtitle = '';
        if (conv.nombre_actividad) {
            subtitle = conv.nombre_actividad;
            if (conv.nombre_distrito) subtitle += ' - ' + conv.nombre_distrito;
        }
        DOM.chatSubtitle.textContent = subtitle || 'Toca para ver info';

        // Actualizar lista
        renderConversations(conversaciones);

        // Cargar mensajes
        await loadMessages(idconversacion);

        // En móvil, ocultar sidebar
        if (window.innerWidth <= 991.98) {
            DOM.chatSidebar.classList.add('hidden');
        }
    }

    /**
     * Cargar mensajes de una conversación
     */
    async function loadMessages(idconversacion) {
        try {
            const response = await fetch(`../api/chat_api.php?action=obtener_mensajes&idconversacion=${idconversacion}`);
            const data = await response.json();

            if (data.success) {
                mensajes = data.mensajes;
                renderMessages();
                scrollToBottom();

                if (mensajes.length > 0) {
                    ultimoMensajeId = mensajes[mensajes.length - 1].idmensaje;
                }
            } else {
                showError('No se pudieron cargar los mensajes');
            }
        } catch (error) {
            console.error('Error al cargar mensajes:', error);
        }
    }

    /**
     * Renderizar mensajes
     */
    function renderMessages() {
        if (mensajes.length === 0) {
            DOM.messagesContainer.innerHTML = `
                <div class="no-messages">
                    <i class="bi bi-chat-dots"></i>
                    <p>No hay mensajes aún</p>
                    <small>Sé el primero en escribir</small>
                </div>
            `;
            return;
        }

        let lastDate = '';
        const html = mensajes.map(msg => {
            const esMio = msg.emisor_id == usuarioId;
            const tiempo = new Date(msg.fecha_envio).toLocaleTimeString('es', { hour: '2-digit', minute: '2-digit' });

            // Divider de fecha
            const msgDate = formatDate(msg.fecha_envio);
            let dateDivider = '';
            if (msgDate !== lastDate) {
                dateDivider = `<div class="date-divider"><span>${msgDate}</span></div>`;
                lastDate = msgDate;
            }

            return `
                ${dateDivider}
                <div class="message-wrapper ${esMio ? 'sent' : 'received'}">
                    <div class="message-bubble">
                        ${!esMio ? `<div class="message-sender">${escapeHtml(msg.emisor_nombre)}</div>` : ''}
                        <div class="message-text">${escapeHtml(msg.mensaje)}</div>
                        <div class="message-time">
                            ${tiempo}
                            ${esMio ? '<i class="bi bi-check-all read-status sent"></i>' : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        DOM.messagesContainer.innerHTML = html;
        scrollToBottom();
    }

    /**
     * Enviar mensaje
     */
    async function sendMessage() {
        const mensaje = DOM.messageInput.value.trim();
        if (!mensaje || !conversacionActual) return;

        // Deshabilitar input
        DOM.messageInput.disabled = true;
        DOM.sendBtn.disabled = true;

        try {
            const formData = new FormData();
            formData.append('action', 'enviar_mensaje');
            formData.append('idconversacion', conversacionActual.idconversacion);
            formData.append('mensaje', mensaje);

            const response = await fetch('../api/chat_api.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                DOM.messageInput.value = '';
                // Los nuevos mensajes aparecerán en la próxima actualización
                setTimeout(() => checkNewMessages(), 500);
            } else {
                showError('No se pudo enviar el mensaje');
            }
        } catch (error) {
            console.error('Error al enviar mensaje:', error);
            showError('Error de conexión');
        } finally {
            DOM.messageInput.disabled = false;
            DOM.sendBtn.disabled = false;
            DOM.messageInput.focus();
        }
    }

    /**
     * Polling - Verificar nuevos mensajes
     */
    function startPolling() {
        pollingInterval = setInterval(() => {
            if (conversacionActual) {
                checkNewMessages();
            }
            // También actualizar lista de conversaciones cada 10 segundos
            if (Math.random() < 0.33) { // ~cada 9 segundos
                loadConversations();
            }
        }, 3000);
    }

    /**
     * Verificar nuevos mensajes
     */
    async function checkNewMessages() {
        if (!conversacionActual || ultimoMensajeId === 0) return;

        try {
            const response = await fetch(
                `../api/chat_api.php?action=obtener_nuevos_mensajes&idconversacion=${conversacionActual.idconversacion}&desde_id=${ultimoMensajeId}`
            );
            const data = await response.json();

            if (data.success && data.mensajes.length > 0) {
                // Agregar nuevos mensajes
                const hayMensajesDeOtros = data.mensajes.some(m => m.emisor_id != usuarioId);

                mensajes.push(...data.mensajes);
                renderMessages();
                scrollToBottom();

                ultimoMensajeId = data.mensajes[data.mensajes.length - 1].idmensaje;

                // Notificación
                if (hayMensajesDeOtros) {
                    playNotificationSound();
                    showNotification(data.mensajes[0]);
                }
            }
        } catch (error) {
            console.error('Error al verificar nuevos mensajes:', error);
        }
    }

    /**
     * Búsqueda de conversaciones
     */
    function handleSearch(e) {
        const termino = e.target.value.trim();

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (!termino) {
                renderConversations(conversaciones);
                return;
            }

            const filtradas = conversaciones.filter(c =>
                c.titulo.toLowerCase().includes(termino.toLowerCase())
            );
            renderConversations(filtradas);
        }, 300);
    }

    /**
     * Cerrar chat
     */
    function closeChat() {
        conversacionActual = null;
        mensajes = [];
        ultimoMensajeId = 0;

        DOM.activeChat.classList.add('d-none');
        DOM.emptyChatState.classList.remove('d-none');
    }

    /**
     * Utilidades
     */
    function scrollToBottom() {
        setTimeout(() => {
            DOM.messagesContainer.scrollTop = DOM.messagesContainer.scrollHeight;
        }, 100);
    }

    function playNotificationSound() {
        if (notificationSound) {
            notificationSound.play().catch(e => console.log('No se pudo reproducir sonido'));
        }
    }

    function showNotification(mensaje) {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Nuevo mensaje', {
                body: mensaje.mensaje.substring(0, 50),
                icon: '/favicon.ico'
            });
        }

        // Toast Bootstrap
        DOM.toastBody.textContent = mensaje.mensaje.substring(0, 60) + (mensaje.mensaje.length > 60 ? '...' : '');
        const toast = new bootstrap.Toast(DOM.notificationToast);
        toast.show();
    }

    function formatTime(fecha) {
        if (!fecha) return '';

        const ahora = new Date();
        const entonces = new Date(fecha);
        const diff = ahora - entonces;
        const dias = Math.floor(diff / (1000 * 60 * 60 * 24));

        if (dias === 0) {
            return entonces.toLocaleTimeString('es', { hour: '2-digit', minute: '2-digit' });
        } else if (dias === 1) {
            return 'Ayer';
        } else if (dias < 7) {
            return entonces.toLocaleDateString('es', { weekday: 'short' });
        } else {
            return entonces.toLocaleDateString('es', { day: '2-digit', month: '2-digit' });
        }
    }

    function formatDate(fecha) {
        const hoy = new Date();
        const entonces = new Date(fecha);

        if (hoy.toDateString() === entonces.toDateString()) {
            return 'Hoy';
        }

        const ayer = new Date(hoy);
        ayer.setDate(ayer.getDate() - 1);
        if (ayer.toDateString() === entonces.toDateString()) {
            return 'Ayer';
        }

        return entonces.toLocaleDateString('es', { day: '2-digit', month: '2-digit', year: 'numeric' });
    }

    function truncate(texto, max) {
        return texto.length > max ? texto.substring(0, max) + '...' : texto;
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showError(mensaje) {
        console.error(mensaje);
        // Podrías mostrar un toast de error aquí
    }

    function showTemporaryMessage(mensaje) {
        DOM.toastBody.textContent = mensaje;
        const toast = new bootstrap.Toast(DOM.notificationToast);
        toast.show();
    }

    // Cleanup al salir
    window.addEventListener('beforeunload', () => {
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }
    });

    // API Pública
    return {
        init: init,
        selectConversation: selectConversation
    };
})();

// Solicitar permiso para notificaciones
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}
