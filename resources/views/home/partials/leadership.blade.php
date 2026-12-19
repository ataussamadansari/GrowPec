{{-- =========================================================
      CEO & Other team Message
     ========================================================= --}}
@if(isset($leadershipMessages) && $leadershipMessages->isNotEmpty())
<section class="home-leadership-section" aria-labelledby="homeLeadershipTitle">
    <div class="container">
        <div class="home-leadership-heading">
            <span>Meet Our Leadership</span>
            <h2 id="homeLeadershipTitle">A Message from <em>GrowPec</em></h2>
            <p>Our leadership team shares their vision, values, and commitment to building a brighter future for every student.</p>
        </div>
        <div class="home-leadership-grid">
            @foreach($leadershipMessages->sortByDesc(fn($message) => $message->role === 'ceo') as $leadershipMessage)
            <article class="home-leadership-card home-leadership-card-{{ $leadershipMessage->role }}">
                <div class="home-leadership-card-inner">
                    <div class="home-leadership-portrait">
                        <div class="home-leadership-photo">
                            @if($leadershipMessage->photo_url)
                                <img src="{{ $leadershipMessage->photo_url }}" alt="{{ $leadershipMessage->name }}" loading="lazy">
                            @else
                                <span class="home-leadership-photo-fallback">{{ mb_strtoupper(mb_substr($leadershipMessage->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="home-leadership-photo-note">
                            <i class="bi bi-mortarboard-fill"></i>
                            <span>{{ $leadershipMessage->role === 'ceo' ? 'Empowering Every Student' : 'Building Better Futures' }}</span>
                        </div>
                    </div>
                    <div class="home-leadership-copy">
                        <span class="home-leadership-role">{{ ucfirst($leadershipMessage->role) }}</span>
                        <h3>{{ $leadershipMessage->name }}</h3>
                        <p class="home-leadership-designation">{{ $leadershipMessage->designation }}</p>
                        <p class="home-leadership-message">{{ \Illuminate\Support\Str::limit($leadershipMessage->message, 420) }}</p>
                        <div class="home-leadership-footer">
                            <a href="{{ route('leadership-messages.show', $leadershipMessage) }}" class="home-leadership-link">Read our story <i class="bi bi-arrow-right"></i></a>
                            <div class="home-leadership-signoff">
                                <strong>{{ $leadershipMessage->name }}</strong>
                                <span>{{ $leadershipMessage->designation }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

