self.addEventListener('push', function (event) {
    if (!(self.Notification && self.Notification.permission === 'granted')) {
        return;
    }

    const sendNotification = payload => {
        // you could refresh a notification badge here with postMessage API

        return self.registration.showNotification(payload.title, {
            body:payload.message,
            icon:payload.icon || "",
            data:payload.data || {},
            vibrate:payload.vibrate || [],
        });
    };

    if (event.data) {
        const payload = JSON.parse(event.data.text());

        event.waitUntil(sendNotification(payload));
    }
});
