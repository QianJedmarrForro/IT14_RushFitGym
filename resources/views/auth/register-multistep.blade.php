@extends($isOnboarding ? 'member.layout' : 'layouts.guest')
@section('title', $isOnboarding ? 'Complete Member Onboarding' : 'Member Registration · Rush Fitness')
@push('styles')
<link rel="stylesheet" href="/css/pages/auth-register-multistep.css">
    <link rel="stylesheet" href="/css/clickable-hover.css">
@endpush
@section('content')
<div class="page-shell">
    <header class="brand-bar">
        <a class="brand" href="{{ url('/') }}" aria-label="Rush Gym Fitness home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 8.5v7M3.5 10v4M17.5 8.5v7M20.5 10v4M6.5 12h11"/>
                </svg>
            </span>
            <span>Rush Gym Fitness</span>
        </a>
        <div class="signin-link">
            @if ($isOnboarding)
                Signed in as <strong>{{ $member->email }}</strong>
            @else
                Already a member? <a href="{{ route('login') }}">Sign in</a>
            @endif
        </div>
    </header>

    <section class="registration-card">
        <div class="progress-panel">
            <p class="progress-eyebrow">Member registration</p>
            <ol class="steps" id="stepIndicator" aria-label="Registration progress">
                <span class="progress-line" id="progressLine" aria-hidden="true"></span>
                <li class="step-item is-active" data-step-indicator="0" aria-current="step">
                    <span class="step-number">1</span>
                    <span class="step-label">Fitness goal</span>
                </li>
                <li class="step-item" data-step-indicator="1">
                    <span class="step-number">2</span>
                    <span class="step-label">Your details</span>
                </li>
                <li class="step-item" data-step-indicator="2">
                    <span class="step-number">3</span>
                    <span class="step-label">Availability</span>
                </li>
                <li class="step-item" data-step-indicator="3">
                    <span class="step-number">4</span>
                    <span class="step-label">Membership</span>
                </li>
            </ol>
        </div>

        <form class="form-body" id="memberRegistrationForm" method="POST" action="{{ $formAction }}" novalidate>
            @csrf

            @if ($errors->any())
                <div class="server-errors" role="alert">
                    <strong>Please review the information below.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="form-slide is-active" data-step="0" aria-labelledby="step-one-heading">
                <div class="slide-heading">
                    <p class="slide-kicker">Step 1 of 4</p>
                    <h1 id="step-one-heading">What is your main fitness goal?</h1>
                    <p>Choose the goal that matters most right now. This helps us tailor your gym experience.</p>
                </div>

                <div class="choice-grid" role="radiogroup" aria-label="Main fitness goal">
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="weight_loss" {{ old('fitness_goal', $member?->fitness_goal) === 'weight_loss' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21a9 9 0 1 0-9-9"/><path d="M3 4v5h5"/><path d="m9 12 2 2 4-5"/></svg>
                            </span>
                            <strong>Weight Loss</strong>
                            <small>Build sustainable habits and reduce body fat.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="muscle_gain" {{ old('fitness_goal', $member?->fitness_goal) === 'muscle_gain' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 7.5v9M3.5 9.5v5M17.5 7.5v9M20.5 9.5v5M6.5 12h11"/></svg>
                            </span>
                            <strong>Muscle Gain / Hypertrophy</strong>
                            <small>Grow muscle with focused, progressive training.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="strength_conditioning" {{ old('fitness_goal', $member?->fitness_goal) === 'strength_conditioning' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 2.2 6.8H21l-5.5 4 2.1 6.7-5.6-4.1-5.6 4.1 2.1-6.7-5.5-4h6.8z"/></svg>
                            </span>
                            <strong>Strength &amp; Conditioning</strong>
                            <small>Improve power, movement, and performance.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="endurance_cardio" {{ old('fitness_goal', $member?->fitness_goal) === 'endurance_cardio' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-5 4 10 2-5h6"/></svg>
                            </span>
                            <strong>Endurance &amp; Cardio</strong>
                            <small>Boost stamina, heart health, and energy.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="general_wellness" {{ old('fitness_goal', $member?->fitness_goal) === 'general_wellness' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/></svg>
                            </span>
                            <strong>General Health &amp; Wellness</strong>
                            <small>Move better, feel stronger, and stay active.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="flexibility_mobility" {{ old('fitness_goal', $member?->fitness_goal) === 'flexibility_mobility' ? 'checked' : '' }} required>
                        <span class="choice-content"><strong>Flexibility &amp; Mobility</strong><small>Improve range of motion and ease of movement.</small></span>
                    </label>
                </div>
                <p class="step-error" data-step-error role="alert">Please select your main fitness goal before continuing.</p>
            </section>

            <section class="form-slide" data-step="1" aria-labelledby="step-two-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 2 of 4</p>
                    <h1 id="step-two-heading">Client Information</h1>
                    <p>Tell us a little about yourself so we can create your member profile and keep your account secure.</p>
                </div>

                <div class="field-grid">
                    <div class="field-group full-width">
                        <label class="field-label" for="full_name">Full Name</label>
                        <input class="form-control" id="full_name" name="full_name" type="text" value="{{ old('full_name', $member?->name) }}" autocomplete="name" placeholder="e.g. Alex Rivera" minlength="2" maxlength="120" required>
                        <p class="field-error" data-error-for="full_name"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="email">Email Address</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $member?->email) }}" autocomplete="email" placeholder="alex@example.com" maxlength="255" required>
                        <p class="field-error" data-error-for="email"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="phone">Phone Number</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone', $member?->phone) }}" autocomplete="tel" inputmode="tel" placeholder="09XXXXXXXXX" pattern="(?:\+63|0)9\d{9}" required>
                        <p class="field-hint">Use 09XXXXXXXXX or +639XXXXXXXXX.</p>
                        <p class="field-error" data-error-for="phone"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="date_of_birth">Date of Birth</label>
                        <input class="form-control" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $member?->date_of_birth?->format('Y-m-d')) }}" autocomplete="bday" required>
                        <p class="field-error" data-error-for="date_of_birth"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="female" {{ old('gender', $member?->gender) === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="male" {{ old('gender', $member?->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="non_binary" {{ old('gender', $member?->gender) === 'non_binary' ? 'selected' : '' }}>Non-binary</option>
                            <option value="prefer_not_to_say" {{ old('gender', $member?->gender) === 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                        <p class="field-error" data-error-for="gender"></p>
                    </div>
                    @unless ($isOnboarding)
                        <div class="field-group">
                            <label class="field-label" for="password">Password</label>
                            <div class="password-control">
                                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters" minlength="8" required>
                                <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                    <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                                    <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                            </div>
                            <p class="field-hint">Use at least 8 characters.</p>
                            <p class="field-error" data-error-for="password"></p>
                        </div>
                        <div class="field-group">
                            <label class="field-label" for="password_confirmation">Confirm Password</label>
                            <div class="password-control">
                                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repeat your password" minlength="8" required>
                                <button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">
                                    <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                                    <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                            </div>
                            <p class="field-error" data-error-for="password_confirmation"></p>
                        </div>
                    @endunless
                    <div class="field-group">
                        <label class="field-label" for="emergency_contact_name">Emergency Contact Name</label>
                        <input class="form-control" id="emergency_contact_name" name="emergency_contact_name" type="text" value="{{ old('emergency_contact_name', $member?->emergency_contact_name) }}" autocomplete="off" placeholder="Contact person's full name" minlength="2" maxlength="120" required>
                        <p class="field-error" data-error-for="emergency_contact_name"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="emergency_contact_phone">Emergency Contact Phone</label>
                        <input class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" type="tel" value="{{ old('emergency_contact_phone', $member?->emergency_contact_phone) }}" autocomplete="off" inputmode="tel" placeholder="09XXXXXXXXX" pattern="(?:\+63|0)9\d{9}" required>
                        <p class="field-error" data-error-for="emergency_contact_phone"></p>
                    </div>
                </div>
                <p class="step-error" data-step-error role="alert">Please correct the highlighted fields before continuing.</p>
            </section>

            <section class="form-slide" data-step="2" aria-labelledby="step-three-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 3 of 4</p>
                    <h1 id="step-three-heading">Schedule Availability</h1>
                    <p>Select every day you are usually available, then choose a time window within our operating hours.</p>
                </div>

                <div class="field-group">
                    <span class="field-label">Available Days</span>
                    <div class="days-grid" role="group" aria-label="Available days">
                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <label class="day-toggle">
                                <input type="checkbox" name="available_days[]" value="{{ strtolower($day) }}" {{ in_array(strtolower($day), old('available_days', $member?->available_days ?? []), true) ? 'checked' : '' }}>
                                <span>{{ substr($day, 0, 3) }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="field-error" id="availableDaysError"></p>
                </div>

                <div class="time-card">
                    <div class="time-grid">
                        <div class="field-group">
                            <label class="field-label" for="available_from">Available From</label>
                            <input class="form-control" id="available_from" name="available_from" type="time" value="{{ old('available_from', $member?->available_from ? substr($member->available_from, 0, 5) : '07:00') }}" min="07:00" max="20:59" step="60" required>
                            <p class="field-error" data-error-for="available_from"></p>
                        </div>
                        <div class="time-separator" aria-hidden="true">to</div>
                        <div class="field-group">
                            <label class="field-label" for="available_until">Available Until</label>
                            <input class="form-control" id="available_until" name="available_until" type="time" value="{{ old('available_until', $member?->available_until ? substr($member->available_until, 0, 5) : '09:00') }}" min="07:01" max="21:00" step="60" required>
                            <p class="field-error" data-error-for="available_until"></p>
                        </div>
                    </div>
                    <div class="hours-note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Gym hours: 7:00 AM–9:00 PM
                    </div>
                </div>
                <p class="step-error" data-step-error role="alert">Choose at least one day and a valid time range between 7:00 AM and 9:00 PM.</p>
            </section>

            <section class="form-slide" data-step="3" aria-labelledby="step-four-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 4 of 4</p>
                    <h1 id="step-four-heading">Select a Membership Plan &amp; Coaching Preference</h1>
                    <p>Pick the membership and coaching setup that best supports your goal. You can update these later with the front desk.</p>
                </div>

                <div class="plan-grid" role="radiogroup" aria-label="Membership plan">
                    @foreach ($plans as $slug => $plan)
                        <label class="plan-card">
                            <input type="radio" name="membership_plan" value="{{ $slug }}" {{ old('membership_plan', $member?->membership_plan) === $slug ? 'checked' : '' }} required>
                            <span class="plan-content"><span class="plan-image" style="background-image:url('{{ $plan['image'] }}')"></span><span class="plan-name">{{ $plan['label'] }}</span><span class="plan-price">₱{{ number_format((float)$plan['amount'], 2) }} <small>/ {{ $plan['duration_days'] }} {{ Str::plural('day', $plan['duration_days']) }}</small></span><span class="plan-features"><span>Full gym access</span><span>Member QR pass</span><span>Locker room access</span></span></span>
                        </label>
                    @endforeach
                </div>

                <hr class="section-divider">

                <h2 class="subheading">Coaching Preference</h2>
                <div class="coach-options" role="radiogroup" aria-label="Coaching preference">
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="self_guided" {{ old('coaching_preference', $member?->coaching_preference) === 'self_guided' ? 'checked' : '' }} required>
                        <span><strong>Self-Guided / No Coach</strong><small>Train independently at your own pace.</small></span>
                    </label>
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="personal" {{ old('coaching_preference', $member?->coaching_preference) === 'personal' ? 'checked' : '' }} required>
                        <span><strong>Personal 1-on-1 Coaching</strong><small>Individual attention and a tailored program.</small></span>
                    </label>
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="group" {{ old('coaching_preference', $member?->coaching_preference) === 'group' ? 'checked' : '' }} required>
                        <span><strong>Group Class Coaching</strong><small>High-energy coaching with a supportive group.</small></span>
                    </label>
                </div>

                <div class="coach-picker" id="coachPicker">
                    <label class="field-label" for="preferred_coach">Preferred Coach <span class="optional">Optional</span></label>
                    <select class="form-control" id="preferred_coach" name="preferred_coach">
                        <option value="">No preference — match me with someone</option>
                        @foreach ($coaches as $coach)
                            <option value="{{ $coach->id }}" {{ (string) old('preferred_coach', $member?->coach_id) === (string) $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                        @endforeach
                    </select>
                    <div id="preferredDateField" hidden>
                        <label class="field-label" for="preferred_date">Preferred training date (Manila) <span class="optional">Optional</span></label>
                        <input class="form-control" id="preferred_date" name="preferred_date" type="date" min="{{ now('Asia/Manila')->toDateString() }}" value="{{ old('preferred_date') }}">
                        <p class="field-error" data-error-for="preferred_date"></p>
                    </div>
                </div>

                <hr class="section-divider">
                <h2 class="subheading">Payment Method</h2>
                <div class="payment-options" role="radiogroup" aria-label="Payment method">
                    <label class="payment-option"><input type="radio" name="payment_method" value="cash" checked required><span>Cash at the front desk</span></label>
                </div>
                <p class="step-error" data-step-error role="alert">Please select a membership plan, coaching preference, and payment method.</p>
            </section>

            <div class="form-actions">
                <button class="button button-secondary" id="previousButton" type="button" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    Previous
                </button>
                <span class="step-count" id="stepCount">Step 1 of 4</span>
                <button class="button button-primary" id="nextButton" type="button" title="Continue to the next step">
                    Next
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
                <button class="button button-primary" id="submitButton" type="submit" hidden>{{ ! $isOnboarding ? 'Complete Registration' : ($member->approval_status === 'approved' ? 'Complete Profile' : 'Submit for Admin Approval') }}</button>
            </div>
        </form>
    </section>
</div>


<script>
    (function () {
        'use strict';

        var form = document.getElementById('memberRegistrationForm');
        var slides = Array.prototype.slice.call(document.querySelectorAll('[data-step]'));
        var indicators = Array.prototype.slice.call(document.querySelectorAll('[data-step-indicator]'));
        var nextButton = document.getElementById('nextButton');
        var previousButton = document.getElementById('previousButton');
        var submitButton = document.getElementById('submitButton');
        var stepCount = document.getElementById('stepCount');
        var progressLine = document.getElementById('progressLine');
        var coachPicker = document.getElementById('coachPicker');
        var preferredCoach = document.getElementById('preferred_coach');
        var dateOfBirth = document.getElementById('date_of_birth');
        var availableFrom = document.getElementById('available_from');
        var availableUntil = document.getElementById('available_until');
        var currentStep = {{ $errors->any() ? 1 : 0 }};

        var fieldMessages = {
            full_name: 'Enter the member\'s full name.',
            email: 'Enter a valid email address.',
            phone: 'Enter a valid Philippine mobile number.',
            date_of_birth: 'Select a valid date of birth.',
            gender: 'Select a gender option.',
            emergency_contact_name: 'Enter an emergency contact name.',
            emergency_contact_phone: 'Enter a valid emergency contact number.',
            password: 'Use at least 8 characters for your password.',
            password_confirmation: 'Confirm your password.',
            available_from: 'Choose a start time from 7:00 AM onward.',
            available_until: 'Choose an end time no later than 9:00 PM.'
        };

        function todayAsDateInput() {
            var today = new Date();
            var localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000);

            return localDate.toISOString().slice(0, 10);
        }

        dateOfBirth.max = todayAsDateInput();

        function updateView(isReversing) {
            slides.forEach(function (slide, index) {
                var isActive = index === currentStep;
                slide.hidden = !isActive;
                slide.classList.toggle('is-active', isActive);
                slide.classList.toggle('is-reversing', isActive && isReversing);
            });

            indicators.forEach(function (indicator, index) {
                indicator.classList.toggle('is-active', index === currentStep);
                indicator.classList.toggle('is-complete', index < currentStep);
                if (index === currentStep) {
                    indicator.setAttribute('aria-current', 'step');
                } else {
                    indicator.removeAttribute('aria-current');
                }
            });

            progressLine.style.width = (currentStep / (slides.length - 1) * 75) + '%';
            previousButton.hidden = currentStep === 0;
            nextButton.hidden = currentStep === slides.length - 1;
            submitButton.hidden = currentStep !== slides.length - 1;
            stepCount.textContent = 'Step ' + (currentStep + 1) + ' of ' + slides.length;
            updateNavigationState();

            var heading = slides[currentStep].querySelector('h1');
            if (heading) {
                heading.setAttribute('tabindex', '-1');
                heading.focus({ preventScroll: true });
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function showFieldError(field, message) {
            var error = document.querySelector('[data-error-for="' + field.name + '"]');
            field.classList.toggle('is-invalid', Boolean(message));
            field.setAttribute('aria-invalid', message ? 'true' : 'false');
            if (error) {
                error.textContent = message || '';
            }
        }

        function validateStandardFields(slide) {
            var isValid = true;
            var fields = Array.prototype.slice.call(slide.querySelectorAll('input:not([type="radio"]):not([type="checkbox"]), select'));

            fields.forEach(function (field) {
                if (field.disabled) {
                    return;
                }

                var message = '';
                if (!field.checkValidity()) {
                    message = fieldMessages[field.name] || field.validationMessage;
                    isValid = false;
                }
                showFieldError(field, message);
            });

            return isValid;
        }

        function validateTimeRange() {
            var from = availableFrom.value;
            var until = availableUntil.value;
            var fromMessage = '';
            var untilMessage = '';

            if (!from || from < '07:00' || from >= '21:00') {
                fromMessage = 'Start time must be at or after 7:00 AM and before 9:00 PM.';
            }

            if (!until || until > '21:00' || until <= '07:00') {
                untilMessage = 'End time must be after 7:00 AM and no later than 9:00 PM.';
            } else if (from && until <= from) {
                untilMessage = 'Available Until must be later than Available From.';
            }

            showFieldError(availableFrom, fromMessage);
            showFieldError(availableUntil, untilMessage);

            return !fromMessage && !untilMessage;
        }

        function isStepComplete(step) {
            var slide = slides[step];

            if (step === 0) {
                return Boolean(slide.querySelector('input[name="fitness_goal"]:checked'));
            }

            if (step === 1) {
                var fields = Array.prototype.slice.call(slide.querySelectorAll('input:not([type="radio"]):not([type="checkbox"]), select'));
                var fieldsValid = fields.every(function (field) {
                    return field.disabled || field.checkValidity();
                });
                var password = document.getElementById('password');
                var passwordConfirmation = document.getElementById('password_confirmation');
                var passwordsMatch = !password || !passwordConfirmation || password.value === passwordConfirmation.value;

                return fieldsValid && passwordsMatch;
            }

            if (step === 2) {
                var hasDay = Boolean(slide.querySelector('input[name="available_days[]"]:checked'));
                var from = availableFrom.value;
                var until = availableUntil.value;

                return hasDay && from >= '07:00' && from < '21:00' && until > from && until <= '21:00';
            }

            if (step === 3) {
                return Boolean(slide.querySelector('input[name="membership_plan"]:checked'))
                    && Boolean(slide.querySelector('input[name="coaching_preference"]:checked'))
                    && Boolean(slide.querySelector('input[name="payment_method"]:checked'));
            }

            return false;
        }

        function updateNavigationState() {
            var isComplete = isStepComplete(currentStep);
            nextButton.disabled = currentStep === slides.length - 1;
            nextButton.title = isComplete
                ? 'Continue to the next step'
                : 'Click to review the required fields on this step';
            submitButton.disabled = currentStep !== slides.length - 1;
        }

        function validateStep(step) {
            var slide = slides[step];
            var stepError = slide.querySelector('[data-step-error]');
            var isValid = true;

            if (step === 0) {
                isValid = Boolean(slide.querySelector('input[name="fitness_goal"]:checked'));
            } else if (step === 1) {
                isValid = validateStandardFields(slide);
                var password = document.getElementById('password');
                var passwordConfirmation = document.getElementById('password_confirmation');
                if (password && passwordConfirmation && password.value !== passwordConfirmation.value) {
                    showFieldError(passwordConfirmation, 'Passwords do not match.');
                    isValid = false;
                }
            } else if (step === 2) {
                var hasDay = Boolean(slide.querySelector('input[name="available_days[]"]:checked'));
                document.getElementById('availableDaysError').textContent = hasDay ? '' : 'Select at least one available day.';
                isValid = hasDay && validateStandardFields(slide) && validateTimeRange();
            } else if (step === 3) {
                var hasPlan = Boolean(slide.querySelector('input[name="membership_plan"]:checked'));
                var hasCoaching = Boolean(slide.querySelector('input[name="coaching_preference"]:checked'));
                var hasPayment = Boolean(slide.querySelector('input[name="payment_method"]:checked'));
                isValid = hasPlan && hasCoaching && hasPayment && validateStandardFields(slide);
            }

            stepError.classList.toggle('is-visible', !isValid);

            if (!isValid) {
                var invalidField = slide.querySelector('.is-invalid, input:invalid, select:invalid');
                if (invalidField) {
                    invalidField.focus();
                }
            }

            return isValid;
        }

        function updateCoachPicker() {
            var selected = form.querySelector('input[name="coaching_preference"]:checked');
            var needsCoach = selected && selected.value !== 'self_guided';
            coachPicker.classList.toggle('is-visible', Boolean(needsCoach));
            preferredCoach.disabled = !needsCoach;
            if (!needsCoach) {
                preferredCoach.value = '';
            }
            document.getElementById('preferredDateField').hidden = !preferredCoach.value;
            document.getElementById('preferred_date').disabled = !preferredCoach.value;
        }

        nextButton.addEventListener('click', function () {
            if (!validateStep(currentStep)) {
                return;
            }

            currentStep += 1;
            updateView(false);
        });

        previousButton.addEventListener('click', function () {
            if (currentStep === 0) {
                return;
            }

            currentStep -= 1;
            updateView(true);
        });

        form.addEventListener('input', function (event) {
            var field = event.target;
            var slide = field.closest('[data-step]');
            if (!slide) {
                return;
            }

            var stepError = slide.querySelector('[data-step-error]');
            stepError.classList.remove('is-visible');

            if (field.matches('.form-control')) {
                showFieldError(field, '');
            }

            if (field.name === 'coaching_preference' || field.name === 'preferred_coach') {
                updateCoachPicker();
            }

            if (field.name === 'available_from' || field.name === 'available_until') {
                validateTimeRange();
            }

            updateNavigationState();
        });

        form.addEventListener('change', updateNavigationState);

        document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
            var input = document.getElementById(toggle.dataset.passwordToggle);
            toggle.addEventListener('click', function () {
                var isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
                toggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
                toggle.querySelector('[data-password-show]').hidden = !isVisible;
                toggle.querySelector('[data-password-hide]').hidden = isVisible;
                input.focus({ preventScroll: true });
            });
        });

        form.addEventListener('submit', function (event) {
            var firstInvalidStep = -1;

            for (var step = 0; step < slides.length; step += 1) {
                if (!validateStep(step)) {
                    firstInvalidStep = step;
                    break;
                }
            }

            if (firstInvalidStep !== -1) {
                event.preventDefault();
                currentStep = firstInvalidStep;
                updateView(firstInvalidStep < slides.length - 1);
                validateStep(currentStep);
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Submitting…';
        });

        updateCoachPicker();
        updateView(false);
    })();
</script>
@endsection
