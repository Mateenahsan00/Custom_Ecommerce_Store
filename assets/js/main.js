/**
 * 3M Store - Core JavaScript
 * Features: Toast Notifications, Mobile UI, Quick View
 */

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('overlay');
    const header = document.getElementById('header');

    if (menuToggle && mobileMenu && overlay) {
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });

        overlay.addEventListener('click', () => {
            menuToggle.classList.remove('active');
            mobileMenu.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // Scroll Header
    window.addEventListener('scroll', () => {
        if (header) {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
    });

    // Set Active Nav Link
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-links a, .mobile-menu a');
    
    // Newsletter Subscription
    const subscribeForm = document.getElementById('subscribeForm');
    if (subscribeForm) {
        subscribeForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('subBtn');
            const email = document.getElementById('subEmail').value;
            const msg = document.getElementById('subMessage');

            btn.disabled = true;
            btn.textContent = 'Joining...';

            try {
                const response = await fetch('api/subscribe.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `email=${encodeURIComponent(email)}`
                });

                const data = await response.json();
                
                msg.style.display = 'block';
                msg.textContent = data.message;
                msg.style.color = data.success ? '#4ade80' : '#f87171';

                if (data.success) {
                    subscribeForm.reset();
                    toast.show(data.message);
                }
            } catch (error) {
                toast.show('An error occurred. Please try again.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Join';
            }
        });
    }
});

// Toast System
const toast = {
    show: function(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        const el = document.createElement('div');
        el.className = `toast toast-${type}`;
        el.innerHTML = `
            <span class="toast-message">${message}</span>
        `;
        container.appendChild(el);
        
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(100%)';
            setTimeout(() => el.remove(), 300);
        }, 3000);
    }
};

// Future: Quick View Logic
function openQuickView(productId) {
    console.log('Opening quick view for:', productId);
    // Modal implementation will go here
}

// Future: Wishlist Logic
function toggleWishlist(productId) {
    console.log('Toggling wishlist for:', productId);
    toast.show('Added to Wishlist!');
}
