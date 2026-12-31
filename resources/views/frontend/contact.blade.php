<x-frontend.layout title="Contact - Omnivibe">

    <x-frontend.navbar />

    <!-- Contact Hero -->
    <section class="contact-hero">

        <div class="container">

            <div class="row align-items-center gx-lg-4">

                <div class="col-lg-5">

                    <span class="section-tag">
                        CONTACT US
                    </span>

                    <h1>
                        We're Always Happy
                        <span>to Hear From You.</span>
                    </h1>

                    <p>
                        Questions, feedback, collaborations, or simply want to say hello?
                        Our inbox is always open. We'd love to hear from you and will get
                        back to you as soon as possible.
                    </p>

                    <div class="hero-contact">

                        <div class="hero-contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <span>hello@omnivibe.com</span>
                        </div>

                        <div class="hero-contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <span>+91 98765 43210</span>
                        </div>

                        <div class="hero-contact-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Ahmedabad, Gujarat, India</span>
                        </div>

                    </div>

                    <a href="#contact-form" class="primary-btn">
                        Send a Message
                    </a>

                </div>

                <div class="col-lg-7">

                    <div class="contact-hero-card">

                        <img src="{{ asset('images/contact-hero.jpg') }}" alt="Contact Omnivibe">

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="contact-info">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <h4>Email Us</h4>

                        <p>
                            Have questions or feedback? Send us an email anytime.
                        </p>

                        <a href="mailto:hello@omnivibe.com">
                            hello@omnivibe.com
                        </a>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <h4>Call Us</h4>

                        <p>
                            We'd be happy to assist you during business hours.
                        </p>

                        <a href="tel:+919876543210">
                            +91 98765 43210
                        </a>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <h4>Visit Us</h4>

                        <p>
                            Our team is based in Ahmedabad, Gujarat, India.
                        </p>

                        <span>
                            Ahmedabad, Gujarat
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <x-frontend.footer />

</x-frontend.layout>
