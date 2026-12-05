@foreach($lavages as $lavage)

<div class="lavage-card">

    <div class="card-img">
        <img src="{{ asset('storage/'.$lavage->photo) }}">
        <span class="badge">{{ $lavage->type }}</span>
    </div>

    <div class="card-body">
        <h3>{{ $lavage->name }}</h3>
        <p class="phone">{{ $lavage->telephone }}</p>

        <div class="packs">
            @foreach($lavage->packs as $pack)
                <div class="pack">
                    <h4>{{ $pack->name }}</h4>
                    <p>{{ $pack->price }} DH</p>
                </div>
            @endforeach
        </div>

        <div class="gallery">
            @foreach($lavage->images as $img)
                <img src="{{ asset('storage/'.$lavage->image) }}" width="200">
            @endforeach
        </div>

        <button class="btn-book">Réserver</button>
    </div>

</div>

@endforeach