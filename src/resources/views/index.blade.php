@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
  <div class="create">
      <a href="/register" class="create_button">＋新規作成</a>
  </div>
  <div class="view">
    <table class="list-table">
      <tbody>
        @foreach($shopping_list as $list)
        <tr>
          <td class="list-table__date">{{ $list->name ?? $list->created_at->format('Y-m-d H:i') }}</td>

          <td class="list-table__button">
            <a href="/detail/{{ $list->id }}" class="detail">詳細</a>
            <form action="/detail/{{ $list->id }}/delete" method="POST" style="display:inline" onsubmit="return confirm('本当に削除しますか');">
              @csrf
              @method('DELETE')
              <button class="destroy">削除</button>
            </form>
          </td>
        </tr>
        @endforeach  
      </tbody>  
    </table>
  </div>
@endsection