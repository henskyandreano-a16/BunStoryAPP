<select name="security_question" class="input" required>
    <option value="">Pilih pertanyaan keamanan</option>
    @foreach (\App\Models\Customer::QUESTIONS as $key => $question)
        <option value="{{ $key }}">{{ $question }}</option>
    @endforeach
</select>
<input name="security_answer" maxlength="100" autocomplete="off" class="input" placeholder="Jawaban (untuk lupa password)" required>
