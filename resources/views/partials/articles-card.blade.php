<form action="{{ route('editor.articles.flags', $article) }}" method="POST" data-flags-form
    class="inline-flex items-center gap-1">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" value="{{ request('status', 'all') }}">
    <button type="submit" name="toggle_headline" value="1"
        class="px-2 py-1 rounded text-[11px] font-semibold border transition-colors cursor-pointer {{ $article->is_headline ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}"
        title="Jadikan Berita Utama (Headline)">
        Headline
    </button>
    <button type="submit" name="toggle_breaking" value="1"
        class="px-2 py-1 rounded text-[11px] font-semibold border transition-colors cursor-pointer {{ $article->is_breaking ? 'bg-error text-on-error border-error' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}"
        title="Sematkan ke Kabar Penting / Breaking">
        Breaking
    </button>
</form>
