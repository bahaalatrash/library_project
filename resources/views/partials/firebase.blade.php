<script type="module">
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-app.js";
    import {
        getMessaging,
        getToken,
        onMessage
    } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBhSOZYJVf873TdZArVowT9e0BQA3Rp07A",
        authDomain: "library-system-4e245.firebaseapp.com",
        projectId: "library-system-4e245",
        storageBucket: "library-system-4e245.firebasestorage.app",
        messagingSenderId: "244533539061",
        appId: "1:244533539061:web:4971f03d319463a628d5bc",
        measurementId: "G-DDQ4XVSERJ"
    };

    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    Notification.requestPermission().then(permission => {
        if (permission === 'granted') {
            console.log('indise')
            getToken(messaging, {
                vapidKey: "BFBfgT5kUgk1t7yESKLGbrMdHtxNb9dm2qvC7u8tPykdJpo64amXabSkxIIYVI3_K6l0DYLBWx-YUMxBFc0v_Zo"
            }).then(token => {
                console.log('FCM Token:', token);

                fetch('/fcm/register-token', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json', // 🔥 IMPORTANT
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            token
                        })
                    })
                    .then(async res => {
                        const text = await res.text(); // see raw response
                        console.log('RAW RESPONSE:', text);
                        return JSON.parse(text);
                    })
                    .then(data => console.log('OK:', data))
                    .catch(err => console.error('ERROR:', err));

            });
        } else {
            console.log('Permission not granted for notifications');
        }
    });

    // Foreground handler
    onMessage(messaging, payload => {
        console.log('FCM Foreground:', payload);

        // ✅ عرض notification في foreground
        if (Notification.permission === 'granted') {
            new Notification(payload.notification.title, {
                body: payload.notification.body,
                icon: '/logo.png'
            });
        }

        // (اختياري) event
        window.dispatchEvent(new CustomEvent('fcm-message', {
            detail: payload
        }));
    });

    navigator.serviceWorker.register('/firebase-messaging-sw.js')
        .then(registration => {
            console.log('SW registered');
        })
        .catch(err => console.error('SW failed', err));
</script>
