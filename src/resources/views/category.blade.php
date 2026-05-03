@extends('layouts.app')

@section('css')
    <link rel= "stylesheet" href="{{asset('css/category.css')}}" />
@endsection

@section('content')
    @error('name')
        <div class="cate__bad-message" >
            {{$message}}
        </div>
    @enderror
    @if(session('message'))
        <div class="cate__good-message" >
            {{session('message')}}
        </div>
    @endif
    <div class="cate__content">
        <form class="cate__create--form" action="/categories" method="post">
        @csrf
            <div class="form__input--text">
                <input type="text" name="name"></input>
            </div>
            <div>
                <button class="button__create--submit" type="submit">作成</button>
            </div>
        </form>

        <div class="cate__list--title">
            Category
        </div>
        <div class="cate__list-area">
            @foreach($categories as $category)
                <form class="cate__edit--form" method="post">
                @csrf

                    <div class="form__edit--text">
                        <input type="text" name="name" value="{{$category->name}}">
                        <input type="hidden" name="id" value="{{$category->id}}">
                    </div>


                    <div class="cate__list--button-lap">
                        <div class="todo__list--button">
                            <button class="button__update--submit" formaction="/categories/update" name="_method" value="PATCH" type="submit">更新</button>
                            <button class="button__delete--submit" formaction="/categories/delete" name="_method" value="DELETE" type="submit">削除</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
@endsection