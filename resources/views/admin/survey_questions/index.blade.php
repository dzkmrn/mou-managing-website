@extends('layouts.main2')

@section('title', 'Satisfaction Survey')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
            <a href="{{ route('admin.surveys.index') }}" 
               style="color: #0D4690; text-decoration: none; display: flex; align-items: center; transition: color 0.2s ease;"
               onmouseover="this.style.color='#0A3A75'" 
               onmouseout="this.style.color='#0D4690'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>
            </a>
            <h2 style="margin: 0; font-size: 28px; font-weight: 600;">Manajemen Pertanyaan Survei</h2>
        </div>

        @if (session('success'))
            <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 8px; padding: 16px; margin-bottom: 20px; font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Actions --}}
        <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 24px; gap: 10px; flex-wrap: wrap; margin-top: 36px;">
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.survey-questions.create') }}" 
                   style="background-color: #0D4690; color: white; border-radius: 8px; padding: 10px 20px; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: flex; align-items: center; gap: 8px;"
                   onmouseover="this.style.backgroundColor='#0A3A75'" 
                   onmouseout="this.style.backgroundColor='#0D4690'">
                    Tambah Pertanyaan Baru
                </a>
            </div>
        </div>

        {{-- Table --}}
        <table style="width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden;">
            <thead style="background-color: #E7EDF4">
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">No</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Pertanyaan</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Tipe Program</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $question)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $loop->iteration }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600; max-width: 300px;">
                        <div style="word-wrap: break-word; line-height: 1.4;">{{ $question->question_text }}</div>
                    </td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 8px; background-color: #E2F0FD; color: #0D6EFD;">
                            {{ $question->program_type }}
                        </span>
                    </td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                        <button onclick="showEditModal({{ $question->id }}, '{{ addslashes($question->question_text) }}', '{{ $question->program_type }}')" 
                                style="color: #0D4690; text-decoration: underline; background: none; border: none; cursor: pointer; font-size: 16px; font-weight: 600; margin-right: 15px;">
                            Edit
                        </button>
                        <form action="{{ route('admin.survey-questions.destroy', $question->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    style="color: #0D4690; text-decoration: underline; background: none; border: none; cursor: pointer; font-size: 16px; font-weight: 600;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #6c757d;">Tidak ada pertanyaan survei</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Edit --}}
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1050; justify-content: center; align-items: center;">
        <div style="background: white; padding: 30px; border-radius: 10px; width: 600px; max-width: 90%; box-shadow: 0 5px 15px rgba(0,0,0,.08); max-height: 90vh; overflow-y: auto;">
            <h2 style="font-size: 24px; font-weight: 600; color: #212529; margin: 0 0 30px 0; text-align: center;">Edit Pertanyaan Survei</h2>
            
            <div id="editErrorMessages" style="display: none; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
                <ul id="editErrorList" style="margin: 0; padding-left: 20px;"></ul>
            </div>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 20px;">
                    <label for="edit_question_text" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Pertanyaan:</label>
                    <textarea name="question_text" id="edit_question_text" rows="3" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;"></textarea>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tipe Program:</label>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($programs as $program)
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 16px; color: #495057;">
                                <input type="radio" name="program_type" value="{{ $program }}" required 
                                    style="width: 18px; height: 18px; accent-color: #0D4690;">
                                <span>{{ $program }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeEditModal()" 
                        style="background: transparent; color: #6c757d; padding: 12px 24px; border: 1px solid #6c757d; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 500; height: 42px;"
                        onmouseover="this.style.backgroundColor='#f8f9fa'"
                        onmouseout="this.style.backgroundColor='transparent'">
                        Batal
                    </button>
                    <button type="submit" 
                        style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; width: 180px; height: 42px;"
                        onmouseover="this.style.backgroundColor='#0A3A75'"
                        onmouseout="this.style.backgroundColor='#0D4690'">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showEditModal(id, questionText, programType) {
            // Set form action
            document.getElementById('editForm').action = `{{ route('admin.survey-questions.index') }}/${id}`;
            
            // Fill form data
            document.getElementById('edit_question_text').value = questionText;
            
            // Set selected program type
            const radioButtons = document.querySelectorAll('input[name="program_type"]');
            radioButtons.forEach(radio => {
                radio.checked = (radio.value === programType);
            });
            
            // Hide error messages
            document.getElementById('editErrorMessages').style.display = 'none';
            
            // Show modal
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // Handle form submission with AJAX for better UX
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const actionUrl = this.action;
            
            fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal and reload page
                    closeEditModal();
                    location.reload();
                } else {
                    // Show validation errors
                    const errorDiv = document.getElementById('editErrorMessages');
                    const errorList = document.getElementById('editErrorList');
                    
                    errorList.innerHTML = '';
                    if (data.errors) {
                        Object.values(data.errors).forEach(errorArray => {
                            errorArray.forEach(error => {
                                const li = document.createElement('li');
                                li.textContent = error;
                                errorList.appendChild(li);
                            });
                        });
                    }
                    
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback: submit normally
                this.submit();
            });
        });
    </script>
@endsection