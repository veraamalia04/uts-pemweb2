<h3>Membuat Tugas</h3>
<form action="/task" method="POST">
    @csrf
    <input type="text" name="deskripsi">
    <button type="submit">Simpan</button>
</form>
<table>
    <thead>
        <th>Deskrispi</th>
        <th>Diselesaikan Pada</th>
        <th colspan="2">Aksi</th>
    </thead>

    <tbody>
        @foreach ($tasks as $task)
            <tr>
                @if(!$task->diselesaikan_pada)
                <td>
                    <form action="/task/{{ $task->id }}" method="POST">
                    @method('PUT')
                    @csrf
                    <input type="text" name="deskripsi" value="{{ $task->deskripsi }}">
                    <button type="submit">Simpan</button>
                    </form>
                </td>
                @else
                <td>{{ $task->deskripsi }}</td>
                @endif
                <td>{{ $task->diselesaikan_pada ?? 'Belum Selesai' }}</td>

                @if(!$task->diselesaikan_pada)

                <td>
                    <form action="/task/{{ $task->id }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit">HAPUS</button>
                </form>
                </td>
                @endif

                @if(!$task->diselsaikan_pada)
                <td>
                    <form action="/task/{{ $task->id }}" method="POST">
                    @method('PATCH')
                    @csrf
                    <button type="submit">Tandai Selesai</button>
                </form>
                </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>