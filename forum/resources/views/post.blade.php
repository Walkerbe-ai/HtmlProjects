<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Посты</title>
    <link rel="stylesheet" href="{{ URL::asset('style.css')}}">
</head>
<body>
    <x-header />
    <section style="margin-top: 5%;">
        @foreach($posts as $item)
        <a href="/postdesc/{{$item['id']}}" style="text-decoration: none">
          <div class="div_column" style="align-items: center">
            <button type="submit" id="btn" style="height: 130px">
              <div class="div_row" style="justify-content: space-between;">
                <div>
                  <div class="div_row">
                    <img src="{{asset("image/chat_bubble.svg")}}" style="width: 40px;height:40px;">
                    <div id="kyk">{{  $item['title']}}</div>
                  </div>
                  <div class="div_row">
                    <img src="{{asset("image/person.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;font-size:15pt;margin-bottom:5px">{{$item->post_user['name']}}</p>
                    <img src="{{asset("image/schedule.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;margin-left:1px;font-size:15pt;margin-bottom:5px">{{$item['created_at']->format('d.m.y')}}</p>
                </div>
                </div>
                
                <div class="div_row" style="width: 15%;">
                  <div class="container" style="width: 100%;">
                   <p class="centered-text">Комментариев</p>
                   <p class="centered-text">{{$item->comment_count}}</p>
                  </div>
                </div>
                
              </div>
            </button>
          </div>  
        </a>
        
        @endforeach
    </section>
    <x-footer />

    
</body>
</html>