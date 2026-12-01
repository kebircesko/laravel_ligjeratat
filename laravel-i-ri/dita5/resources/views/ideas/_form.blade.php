{{-- Nëse validimi në server dështoi, shfaqim gabimet që Laravel i ruajti në session. --}}
@if ($errors->any())
    <div role="alert" class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Tokeni CSRF e lidh formën POST me session e aplikacionit; mos e hiq këtë mbrojtje. --}}
@csrf

{{-- name është çelësi që merr serveri. old ka përparësi pas gabimit; ndryshe përdoret vlera e modelit ose bosh. --}}
<label for="title">Titulli</label>
<input id="title" name="title" value="{{ old('title', $idea->title ?? '') }}" required minlength="5" maxlength="120">

<label for="description">Përshkrimi</label>
<textarea id="description" name="description" required minlength="10" maxlength="2000">{{ old('description', $idea->description ?? '') }}</textarea>

<button>Ruaj idenë</button>
