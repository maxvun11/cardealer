<footer id="contact">
    <div class="footer pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12 d-flex">
                    <div class="titlepage">
                        <h2 class="mt-3">Contact Us</h2>
                    </div>
                    <ul class="location_icon list-unstyled ml-auto mt-3">
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> Malaysia</li>
                        <li><i class="fa fa-phone-volume" aria-hidden="true"></i> +60165885735</li>
                        <li><i class="fa fa-envelope" aria-hidden="true"></i> pytho@gmail.com</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <form class="main_form" method="POST" action="{{ route('contacts.submit') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <input class="contactus form-control" placeholder="Full Name" aria-label="Full Name" type="text" name="full_name" value="{{ old('full_name') }}" maxlength="191" required>
                            </div>
                            <div class="col-md-4">
                                <input class="contactus form-control" placeholder="Email" aria-label="Email" type="email" name="email" maxlength="191" required>
                            </div>
                            <div class="col-md-4">
                                <input class="contactus form-control" placeholder="Phone Number" aria-label="Phone Number" type="tel" name="phone_number" value="{{ old('phone_number') }}" maxlength="20" required>
                            </div>
                            <div class="col-md-10 mt-1">
                                <textarea class="textarea form-control" placeholder="Message" aria-label="Message" name="message" rows="2" maxlength="2000" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-md-2 mt-1">
                                <button class="send_btn btn" type="submit">Send</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row py-2">
                <div class="col-md-12 text-center">
                    <p>&copy; {{ date('Y') }} All Rights Reserved By Pythogorax.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
