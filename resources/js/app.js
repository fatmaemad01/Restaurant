import './bootstrap';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';


window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

// const userId = window.userId;

// هذا رقم اليوزر الحالي
window.Echo.private(`order.${userId}`)
    .listen('.status.updated', (e) => {
        console.log('Order status updated:', e);

        // Alert بسيط
        alert(`Your Order ${e.id} status updated to: ${e.status}`);

        // أو toast باستخدام SweetAlert أو أي مكتبة تانية
        // Swal.fire({
        //     title: 'تحديث حالة الطلب',
        //     text: `تم تغيير الحالة إلى: ${e.order.status}`,
        //     icon: 'info',
        //     timer: 3000,
        //     showConfirmButton: false,
        // });
    });
