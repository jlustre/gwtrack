<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Request an Invitation | GWTracks.com</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#050505] font-sans text-white antialiased">
        @include('layouts.partials.page-chrome')

        <style>
            .gold-text-gradient {
                background: linear-gradient(135deg, #84BB41 0%, #f5d76e 50%, #74A539 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .gold-bg-gradient {
                background: linear-gradient(95deg, #74A539, #84BB41, #f5d76e);
            }
            .glass-card {
                background: rgba(17, 17, 17, 0.72);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(132, 187, 65, 0.2);
            }
            select option {
                color: #111827;
                background-color: #ffffff;
            }
        </style>

        <header class="border-b border-gw-accent/20 bg-black/80 px-6 py-5">
            <div class="mx-auto flex max-w-4xl items-center justify-between">
                <a href="{{ url('/') }}" class="gold-text-gradient text-xl font-bold">GWTracks.com</a>
                <a href="{{ url('/') }}" class="text-sm font-semibold text-gw-accent hover:text-white">&larr; Back to Home</a>
            </div>
        </header>

        <main class="px-6 py-16">
            <div class="mx-auto max-w-3xl">
                <div class="text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-gw-accent">Your Greatway to Growth</p>
                    <h1 class="mt-4 text-3xl font-extrabold leading-tight md:text-5xl">
                        <span class="gold-text-gradient">Request An Invitation</span>
                    </h1>
                    <p class="mx-auto mt-5 max-w-xl text-base leading-7 text-gray-300">
                        GWTracks is a private portal for Greatway Financial Group teams. Tell us about yourself and a member of our leadership team will follow up about next steps.
                    </p>
                </div>

                @if (session('status') === 'invitation-request-submitted')
                    <div class="mt-10 rounded-2xl border border-gw-accent/40 bg-gw-accent/10 p-6 text-center">
                        <p class="text-lg font-bold text-gw-accent">Thank you — your request has been received.</p>
                        <p class="mt-2 text-sm leading-6 text-gray-300">A member of our leadership team will review your request and reach out using the contact details you provided.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('invitation-requests.store') }}" class="glass-card mt-10 rounded-3xl p-6 md:p-10">
                        @csrf

                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <h2 class="text-sm font-bold uppercase tracking-wide text-gw-accent">Your Information</h2>
                            </div>

                            <div>
                                <label for="full_name" class="text-sm font-semibold text-gray-200">Full Name <span class="text-gw-accent">*</span></label>
                                <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="Jane Doe">
                                @error('full_name')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="text-sm font-semibold text-gray-200">Email Address <span class="text-gw-accent">*</span></label>
                                <input id="email" name="email" type="email" required value="{{ old('email') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="jane@example.com">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="text-sm font-semibold text-gray-200">Phone Number</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="(555) 555-5555">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="occupation" class="text-sm font-semibold text-gray-200">Current Occupation</label>
                                <input id="occupation" name="occupation" type="text" value="{{ old('occupation') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="e.g. Sales Manager">
                                @error('occupation')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="city" class="text-sm font-semibold text-gray-200">City</label>
                                <input id="city" name="city" type="text" value="{{ old('city') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                                @error('city')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="state" class="text-sm font-semibold text-gray-200">State / Province</label>
                                <input id="state" name="state" type="text" value="{{ old('state') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                                @error('state')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2 mt-2 border-t border-white/10 pt-6">
                                <h2 class="text-sm font-bold uppercase tracking-wide text-gw-accent">A Little More Context</h2>
                            </div>

                            <div>
                                <label for="sponsor_name" class="text-sm font-semibold text-gray-200">Were You Referred By Someone?</label>
                                <input id="sponsor_name" name="sponsor_name" type="text" value="{{ old('sponsor_name') }}" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="Sponsor or referrer's name">
                                @error('sponsor_name')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="referral_source" class="text-sm font-semibold text-gray-200">How Did You Hear About Us?</label>
                                <select id="referral_source" name="referral_source" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                                    <option value="">Select one</option>
                                    @foreach (['Sponsor or Referral' => 'Sponsor or Referral', 'Social Media' => 'Social Media', 'Search Engine' => 'Search Engine', 'Event or Conference' => 'Event or Conference', 'Other' => 'Other'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('referral_source') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('referral_source')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="preferred_contact_method" class="text-sm font-semibold text-gray-200">Preferred Contact Method</label>
                                <select id="preferred_contact_method" name="preferred_contact_method" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                                    <option value="">No preference</option>
                                    @foreach (['Email', 'Phone', 'Text'] as $method)
                                        <option value="{{ $method }}" @selected(old('preferred_contact_method') === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                                @error('preferred_contact_method')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="best_time_to_contact" class="text-sm font-semibold text-gray-200">Best Time To Contact You</label>
                                <select id="best_time_to_contact" name="best_time_to_contact" class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                                    <option value="">Anytime</option>
                                    @foreach (['Morning', 'Afternoon', 'Evening'] as $time)
                                        <option value="{{ $time }}" @selected(old('best_time_to_contact') === $time)>{{ $time }}</option>
                                    @endforeach
                                </select>
                                @error('best_time_to_contact')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="interest_reason" class="text-sm font-semibold text-gray-200">Why Are You Interested In Joining GWTracks? <span class="text-gw-accent">*</span></label>
                                <textarea id="interest_reason" name="interest_reason" rows="5" required class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-sm text-white shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="Tell us a bit about your background and what you're looking for.">{{ old('interest_reason') }}</textarea>
                                @error('interest_reason')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="gold-bg-gradient mt-8 w-full rounded-full px-7 py-3 text-base font-extrabold text-black shadow-xl transition hover:scale-[1.01]">
                            Submit My Request
                        </button>

                        <p class="mt-4 text-center text-xs text-gray-500">Registration is by sponsor invitation only. Submitting this form does not guarantee access — our team reviews every request.</p>
                    </form>
                @endif
            </div>
        </main>
    </body>
</html>
