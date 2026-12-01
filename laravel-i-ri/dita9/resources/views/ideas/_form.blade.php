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

{{-- Dërgojmë ID-në e kategorisë; @selected ruan zgjedhjen e vjetër ose kategorinë ekzistuese. --}}
<label for="category_id">Kategoria</label>
<select id="category_id" name="category_id" required>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $idea->category_id ?? '') == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<button>Ruaj idenë</button>
