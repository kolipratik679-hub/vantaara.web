    <!-- ============================================
         WHATSAPP FLOATING BUTTON
         ============================================ -->
    <a href="https://wa.me/919371973666?text=Hi%2C%20I%20want%20details%20about%20Vantaara%20Wagholi%20project." 
       class="whatsapp-btn" target="_blank" rel="noopener noreferrer" id="whatsappBtn" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <span class="whatsapp-btn__tooltip">Chat with us</span>
    </a>

    <!-- ============================================
         MOBILE STICKY CTA BAR
         ============================================ -->
    <div class="mobile-cta" id="mobileCta">
        <div class="mobile-cta__grid">
            <a href="tel:+919371973666" class="mobile-cta__item">
                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                Call Now
            </a>
            <a href="https://wa.me/919371973666?text=Hi%2C%20I%20want%20details%20about%20Vantaara%20Wagholi%20project." class="mobile-cta__item" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                WhatsApp
            </a>
            <a href="#enquiry" class="mobile-cta__item" data-scroll-to-form>
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Enquire
            </a>
        </div>
    </div>

    <!-- ============================================
         POPUP / LEAD CAPTURE MODAL
         ============================================ -->
    <div class="popup-overlay" id="popupOverlay">
        <div class="popup">
            <button class="popup__close" id="popupClose" aria-label="Close popup">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>

            <div class="popup__image">
                <img src="assets/images/Vantaara A4-images-0.jpg" alt="Vantaara Premium Homes Wagholi" loading="lazy">
                <div class="popup__image-overlay">
                    <h3>Vantaara Wagholi</h3>
                    <p>Premium 2 & 3 BHK Kid-Centric Homes</p>
                </div>
            </div>

            <div class="popup__form">
                <h3 class="popup__form-title">Get Best Offer</h3>
                <p class="popup__form-subtitle">Register now for exclusive launch pricing</p>

                <form action="backend/submit_lead.php" method="POST" data-lead-form>
                    <input type="hidden" name="form_location" value="popup">
                    <div class="form__group">
                        <input type="text" name="name" class="form__input" placeholder="Your Name *" required>
                    </div>
                    <div class="form__group">
                        <input type="tel" name="phone" class="form__input" placeholder="Phone Number *" required>
                    </div>
                    <div class="form__group">
                        <input type="email" name="email" class="form__input" placeholder="Email Address">
                    </div>
                    <div class="form__group">
                        <select name="configuration" class="form__select">
                            <option value="" disabled selected>Select Configuration</option>
                            <option value="2BHK">2 BHK</option>
                            <option value="3BHK">3 BHK</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn--gold btn--lg form__submit">Get Best Offer</button>
                    <div class="form__success">✓ Thank you! We'll contact you shortly.</div>
                    <p class="form__privacy" style="color: var(--text-muted);">We respect your privacy. No spam, ever.</p>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
