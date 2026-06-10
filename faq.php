<?php include 'includes/header.php'; ?>

<main class="section-padding">
    <div class="container">
        <div class="shop-header">
            <h1 class="shop-title">Frequently Asked Questions</h1>
            <p style="color: var(--gray-mid); max-width: 600px; margin: 0 auto;">Everything you need to know about our products, shipping, and services.</p>
        </div>

        <div class="faq-container" style="max-width: 800px; margin: 60px auto 0;">
            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the shipping time?</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                </div>
                <div class="faq-answer">
                    <p>We typically process orders within 1-2 business days. Shipping usually takes 3-5 business days for domestic orders and 7-14 business days for international orders.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is your return policy?</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                </div>
                <div class="faq-answer">
                    <p>We offer a 30-day return policy for all unused products in their original packaging. Please contact our support team to initiate a return.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you offer international shipping?</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                </div>
                <div class="faq-answer">
                    <p>Yes, we ship to most countries worldwide. Shipping costs and delivery times vary by location and will be calculated at checkout.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I track my order?</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                </div>
                <div class="faq-answer">
                    <p>Once your order has shipped, you will receive an email with a tracking number and a link to track your package.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Are your products genuine?</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                </div>
                <div class="faq-answer">
                    <p>Yes, we only sell authentic, premium electronics from authorized distributors and manufacturers.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.faq-item {
    border-bottom: 1px solid var(--border);
    margin-bottom: 10px;
}

.faq-question {
    padding: 25px 0;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 700;
    font-size: 18px;
    transition: color 0.3s ease;
}

.faq-question:hover {
    color: var(--gray-mid);
}

.faq-question.active svg {
    transform: rotate(180deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.faq-answer p {
    padding-bottom: 25px;
    color: var(--gray-dark);
    line-height: 1.8;
    font-size: 16px;
}

.faq-question.active + .faq-answer {
    max-height: 300px;
}
</style>

<script>
document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
        q.classList.toggle('active');
    });
});
</script>

<?php include 'includes/footer.php'; ?>