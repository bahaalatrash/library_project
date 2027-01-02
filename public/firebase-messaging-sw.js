importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging-compat.js');


firebase.initializeApp({
  apiKey: "AIzaSyBhSOZYJVf873TdZArVowT9e0BQA3Rp07A",
  authDomain: "library-system-4e245.firebaseapp.com",
  projectId: "library-system-4e245",
  storageBucket: "library-system-4e245.firebasestorage.app",
  messagingSenderId: "244533539061",
  appId: "1:244533539061:web:4971f03d319463a628d5bc",
  measurementId: "G-DDQ4XVSERJ"
});


const messaging = firebase.messaging();


messaging.onBackgroundMessage(payload => {
    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
        icon: '/logo.png'
    });
});
