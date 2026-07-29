<?php
/**
 * Title: Product PostGate Download
 * Slug: qodesphere/product-postgate-download
 * Description: PostGate landing download section with Brevo form.
 * Categories: qodesphere-products
 * Keywords: postgate, product, landing, download, brevo, form
 * Inserter: true
 */
?>
<!-- wp:html -->

      <!-- Download Section -->
      <section id="download" class="bg-[#002e1e] py-24 text-white">
      <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-2 lg:px-8">
        <div>
          <span
            class="inline-flex rounded-full border border-[#b1ea03]/30 bg-[#b1ea03]/10 px-4 py-2 text-sm font-bold uppercase tracking-[0.18em] text-[#b1ea03]"
          >
            Download PostGate
          </span>

          <h2 class="mt-6 font-['Lora'] text-4xl font-bold text-white sm:text-5xl">
            Start monetizing your WordPress content
            <span class="text-[#b1ea03]">your way.</span>
          </h2>

          <p class="mt-6 font-['Inter'] text-lg leading-8 text-white/70">
            Get the official download link, a quick-start guide, and everything you
            need to launch your first paywall.
          </p>

          <a
            target="_blank"
            href="https://wordpress.org/plugins/postgate/"
            class="mt-8 inline-flex rounded-full border border-white/20 px-6 py-3 font-semibold text-white transition hover:border-[#b1ea03] hover:text-[#b1ea03] no-underline hover:no-underline"
          >
            View on WordPress.org
          </a>
        </div>

        <div class="space-y-8">
          <div class="sib-form rounded-[2rem] border border-white/10 bg-white/[0.06] p-8 backdrop-blur-xl">
            <div id="sib-form-container" class="sib-form-container">
              <div
                id="error-message"
                class="sib-form-message-panel mb-5 hidden rounded-xl border border-red-400/40 bg-red-950/40 px-4 py-3 text-left text-sm text-red-100"
              >
                <div class="sib-form-message-panel__text sib-form-message-panel__text--center flex items-start gap-3">
                  <span class="sib-form-message-panel__inner-text">
                    We couldn't send the requested information. Please try again.
                  </span>
                </div>
              </div>

              <div
                id="success-message"
                class="sib-form-message-panel mb-5 hidden rounded-xl border border-[#b1ea03]/50 bg-[#b1ea03]/10 px-4 py-3 text-left text-sm text-[#dfff74]"
              >
                <div class="sib-form-message-panel__text sib-form-message-panel__text--center flex items-start gap-3">
                  <span class="sib-form-message-panel__inner-text">
                    We sent your PostGate download link and setup guide to your email.
                  </span>
                </div>
              </div>

              <div id="sib-container" class="sib-container--large sib-container--vertical">
                <form
                  id="sib-form"
                  method="POST"
                  action="https://e48f8974.sibforms.com/serve/MUIFAJDy1sMxl4alscqny5fdKrnSgdF5FI-6zFpdlGNtfJfIYoZ1aXZoTz65JXx2p3zSrdq9o2t4vXR2ony4AOCdjm-HFquGVEz0o82ZT4jaAsgDwTfbfVEQEC0fF_dyj7hufZY7G1KBx-YtJGMtZJ0Ujl1Xw2qPiUr-DOCvflcyPO8C7ESj9mEdEnHccfnlmJnDf_FPig5W8dPU1g=="
                  data-type="subscription"
                >
                  <div class="sib-input sib-form-block">
                    <div class="form__entry entry_block">
                      <div class="form__label-row">
                        <label
                          class="entry__label text-sm font-semibold text-white"
                          for="FIRSTNAME"
                          data-required="*"
                        >
                          First name
                        </label>

                        <div class="entry__field">
                          <input
                            class="input mt-2 w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none placeholder:text-white/40 focus:border-[#b1ea03]"
                            maxlength="200"
                            type="text"
                            id="FIRSTNAME"
                            name="FIRSTNAME"
                            autocomplete="given-name"
                            placeholder="Your first name"
                            data-required="true"
                            required
                          />
                        </div>
                      </div>

                      <label class="entry__error entry__error--primary mt-2 block empty:hidden rounded-lg border border-red-400/40 bg-red-950/40 px-3 py-2 text-left text-sm text-red-100"></label>
                    </div>
                  </div>

                  <div class="sib-input sib-form-block mt-5">
                    <div class="form__entry entry_block">
                      <div class="form__label-row">
                        <label
                          class="entry__label text-sm font-semibold text-white"
                          for="EMAIL"
                          data-required="*"
                        >
                          Email address
                        </label>

                        <div class="entry__field">
                          <input
                            class="input mt-2 w-full rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none placeholder:text-white/40 focus:border-[#b1ea03]"
                            type="text"
                            id="EMAIL"
                            name="EMAIL"
                            autocomplete="email"
                            value=""
                            placeholder="you@example.com"
                            data-required="true"
                            required
                          />
                        </div>
                      </div>

                      <label class="entry__error entry__error--primary mt-2 block empty:hidden rounded-lg border border-red-400/40 bg-red-950/40 px-3 py-2 text-left text-sm text-red-100"></label>
                    </div>
                  </div>

                  <div class="sib-optin sib-form-block mt-5" data-required="false">
                    <div class="form__entry entry_mcq">
                      <div class="form__label-row">
                        <div class="entry__choice">
                          <label class="flex items-start gap-3 text-sm leading-6 text-white/65">
                            <input
                              type="checkbox"
                              class="input_replaced mt-1 h-4 w-4 rounded border-white/20 accent-[#b1ea03]"
                              value="1"
                              id="OPT_IN"
                              name="OPT_IN"
                            />
                            <span>
                              I’d like to receive PostGate updates, WordPress monetization tips,
                              and relevant QodeSphere product news by email. I can unsubscribe at
                              any time.
                              <span class="entry__label entry__label_optin"></span>
                            </span>
                          </label>
                        </div>
                      </div>

                      <label class="entry__error entry__error--primary mt-2 block empty:hidden rounded-lg border border-red-400/40 bg-red-950/40 px-3 py-2 text-left text-sm text-red-100"></label>
                    </div>
                  </div>

                  <div class="sib-captcha sib-form-block mt-5">
                    <div class="form__entry entry_block">
                      <div class="form__label-row">
                        <div
                          class="cf-turnstile g-recaptcha"
                          data-sitekey="0x4AAAAAAEARXoCli_1Bdpi-"
                          id="sib-captcha"
                          data-callback="handleCaptchaResponse"
                          data-language="en"
                        ></div>
                      </div>

                      <label class="entry__error entry__error--primary mt-2 block empty:hidden rounded-lg border border-red-400/40 bg-red-950/40 px-3 py-2 text-left text-sm text-red-100"></label>
                    </div>
                  </div>

                  <div class="sib-form-block mt-6">
                    <button
                      class="sib-form-block__button sib-form-block__button-with-loader inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#b1ea03] px-6 py-4 font-bold text-[#002e1e] transition hover:bg-[#c6ff22]"
                      form="sib-form"
                      type="submit"
                    >
                      <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon h-5 w-5" viewBox="0 0 512 512">
                        <path d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z" />
                      </svg>
                      <span>Get PostGate Free</span>
                    </button>
                  </div>

                  <p class="mt-4 text-center text-xs leading-5 text-white/50">
                    No spam. Unsubscribe anytime.
                    <a href="/privacy-policy/" class="text-white/70 underline hover:text-white no-underline hover:no-underline">
                      Privacy Policy
                    </a>
                  </p>

                  <input
                    type="text"
                    name="email_address_check"
                    value=""
                    class="input--hidden hidden"
                    tabindex="-1"
                    autocomplete="off"
                  />
                  <input type="hidden" name="locale" value="en" />
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      </section>
<!-- /wp:html -->
