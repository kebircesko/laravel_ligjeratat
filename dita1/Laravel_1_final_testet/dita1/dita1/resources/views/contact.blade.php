@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Contact Us</h2>
        <form>
            <!-- Emri -->
            <div class="mb-3">
                <label class="form-label">Emri</label>
                <input type="text" class="form-control" placeholder="Shkruaj emrin tënd">
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Shkruaj email-in tënd">
            </div>

            <!-- Mesazhi -->
            <div class="mb-3">
                <label class="form-label">Mesazhi</label>
                <textarea class="form-control" rows="5" placeholder="Shkruaj mesazhin këtu"></textarea>
            </div>

            <!-- Butoni -->
            <button type="submit" class="btn btn-primary">
                Dërgo
            </button>
        </form>
    </div>
</div>
@endsection