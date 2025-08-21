<x-app-layout>
    {{-- <p style="background: blueviolet; color: white;">{{ $users->name }} </p> --}}
    {{-- <table>
        <thead>
        <tr>
            <th></th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
               <td>{{ $user->id }}</td>
               <td>{{ $user->name }}</td>
               <td>{{ $user->email}}</td>
            </tr>
            @endforeach
        </tbody>
    </table> --}}
    <div class="note-container py-12">
        <a href="{{ route('note.create') }}" class="new-note-btn">
            New Note
        </a>
        <div class="notes">
            @foreach ($notes as $note)
            <div class="note">
                <div class="note-body">
                    {{ Str::words($note->note, 30) }}
                </div>
                <div class="note-buttons">
                    <a href="{{ route('note.show', $note) }}" class="note-view-button">View</a>
                    <a href="{{ route('note.edit', $note)}}" class="note-edit-button">Edit</a>
                    <form action="{{ route('note.destroy', $note) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="note-delete-button">DELETE</button>
                    </form>
                </div>
            </div> 
            @endforeach
        </div>

        <div class="py-6 bg-white">
            {{ $notes->links() }}
        </div>
    </div>
</x-app-layout>
