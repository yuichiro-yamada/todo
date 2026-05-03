@extends('layouts.app')

@section('css')
    <link rel= "stylesheet" href="{{asset('css/index.css')}}" />
@endsection

@section('content')
    @error('content')
        <div class="todo__bad-message" >
            {{$message}}
        </div>
    @enderror
    @error('category_id')
        <div class="todo__bad-message" >
            {{$message}}
        </div>
    @enderror
    @if(session('message'))
        <div class="todo__good-message" >
            {{session('message')}}
        </div>
    @endif
    <div class="todo__content">
        @csrf
        <h2>新規作成</h2>
        <form class="todo__create--form" action="/todos" method="post">
        @csrf
            <div class="todo__create--area">
                <div class="form__input">
                    <div class="form__input--text">
                        <input type="text" name="content"></input>
                    </div>
                    <div class="form__input--category">
                        <select class="form__select--cate" name="category_id">
                            <option value="">カテゴリ</option>
                            @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <button class="button__submit" type="submit">作成</button>
                </div>
            </div>
        </form>

        <h2>Todo検索</h2>
        <form class="todo__create--form" action="/todos/search" method="GET">
            <div class="todo__create--area">
                <div class="form__input">
                    <div class="form__input--text">
                        <input type="text" name="keyword"></input>
                    </div>
                    <div class="form__input--category">
                        <select class="form__select--cate" name="category_id">
                            <option value="">カテゴリ</option>
                            @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <button class="button__submit" type="submit">検索</button>
                </div>
            </div>
        </form>

        <div class="todo__list--title">
            Todo
        </div>
        <div class="todo__list-area">
            @foreach($todos as $todo)
                <form class="todo__edit--form" method="post">
                @csrf
                    <div class="form__edit">
                        <div class="form__edit--text">
                            <input type="text" name="content" value="{{$todo->content}}">
                            <input type="hidden" name="id" value="{{$todo->id}}">
                        </div>
                        <div class="form__edit--category">
                            <select class="form__select--cate-list" name="category_id">
                                @foreach($categories as $category)
                                <option value="{{$category->id}}" {{ $todo->category_id == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="todo__list--button-lap">
                        <div class="todo__list--button">
                            <button class="button__update--submit" formaction="/todos/update" name="_method" value="PATCH" type="submit">更新</button>
                            <button class="button__delete--submit" formaction="/todos/delete" name="_method" value="DELETE" type="submit">削除</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
@endsection