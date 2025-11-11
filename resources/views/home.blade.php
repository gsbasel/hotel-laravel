@extends('layouts.app')
@section('title', 'Home')

@section('content')
<style>
    /* Khusus untuk halaman home */
    .hero-keto {
        height: 100vh;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/room2.jpg') }}') no-repeat center center/cover;
        display: flex;
        align-items: center;
        color: white;
        text-align: left;
    }
    .booking-form-keto {
        background: rgba(0,0,0,0.7);
        padding: 40px;
        border-radius: 8px;
        max-width: 400px;
    }
    .booking-form-keto h2 {
        color: white;
        margin-bottom: 25px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .booking-form-keto .form-control {
        border-radius: 0;
        background: transparent;
        border: 1px solid #ccc;
        color: white;
    }
    .booking-form-keto .form-control::placeholder {
        color: #aaa;
    }
    .btn-check-availability {
        background-color: #e91e63;
        border-color: #e91e63;
        color: white;
        padding: 12px 20px;
        font-weight: 600;
        text-transform: uppercase;
        border-radius: 0;
        width: 100%;
        transition: background-color 0.3s;
    }
    .btn-check-availability:hover {
        background-color: #c2185b;
        border-color: #c2185b;
        color: white;
    }
</style>

<!-- Hero Section dengan Form Booking -->
<section class="hero-keto">
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-1">
                <div class="booking-form-keto">
                    <h2>Book A Room Online</h2>
                    <form action="{{ route('rooms.index') }}" method="GET">
                        <div class="form-group mb-3">
                            <label for="arrival" style="color:#ccc;">Arrival</label>
                            <input type="date" class="form-control" id="arrival" name="check_in" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="departure" style="color:#ccc;">Departure</label>
                            <input type="date" class="form-control" id="departure" name="check_out" required>
                        </div>
                        <button type="submit" class="btn btn-check-availability">Check Availability</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection