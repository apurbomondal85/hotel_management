<section id="booking" class="container booking-bar bg-white p-3 p-lg-4">
    <form class="row g-3 align-items-end" data-booking-form>
        <div class="col-12 col-md-3"><label class="form-label mb-1" for="arrival">Check in</label><input class="form-control" id="arrival" name="arrival" type="date" required></div>
        <div class="col-12 col-md-3"><label class="form-label mb-1" for="departure">Check out</label><input class="form-control" id="departure" name="departure" type="date" required></div>
        <div class="col-6 col-md-2"><label class="form-label mb-1" for="guests">Guests</label><select class="form-select" id="guests" name="guests"><option value="2">2 guests</option><option value="1">1 guest</option><option value="3">3 guests</option><option value="4">4 guests</option></select></div>
        <div class="col-6 col-md-2"><label class="form-label mb-1" for="rooms">Rooms</label><select class="form-select" id="rooms" name="rooms"><option value="1">1 room</option><option value="2">2 rooms</option><option value="3">3 rooms</option></select></div>
        <div class="col-12 col-md-2"><button class="btn btn-accent w-100 py-3" type="submit">Check availability</button></div>
        <div class="col-12"><div class="booking-feedback small" role="status" aria-live="polite"></div></div>
    </form>
</section>
