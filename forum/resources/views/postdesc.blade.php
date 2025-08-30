<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Описание постов</title>
    <link rel="stylesheet" href="{{ URL::asset('style.css')}}">
</head>
<body>
    <x-header />
    <section style="margin-top: 5%;">
        <div class="div_center">
            <div class="div_linear" style="border-radius:2%;width:95%;background-color: rgba(255, 255, 255, 0.658);">
                <div class="div_center" style="">
                    <p class="p_text">{{$posts['title']}}</p>
                </div>
                <div class="div_row" style="border-bottom: 5px solid black;">
                    <img src="{{asset("image/person.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;font-size:15pt;margin-bottom:5px">{{$user_post['name']}}</p>
                    <img src="{{asset("image/schedule.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;margin-left:1px;font-size:15pt;margin-bottom:5px">{{$posts['created_at']->format('d.m.y')}}</p>
                </div>
                <div style="background-color:rgba(59, 233, 210, 0.747);border-radius:0 0px 2% 2%;">
                    <p style="font-size: 20pt;margin-left: 10px;">{{$posts['text']}}</p>
                </div>
                
            </div>
        </div>
        @foreach ($comments as $comment)
        <div class="div_center" style="margin-top:1px;">
            <div class="div_linear2" style="border-radius:3%;width:95%;background-color:rgba(61, 199, 180, 0.747);">
                <div style="border-radius:1%;">
                    <p style="font-size: 20pt;margin-left: 10px;">{{$comment['text']}}</p>
                    
                </div>
                <div class="div_row">
                    <img src="{{asset("image/person.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;font-size:15pt;margin-bottom:5px">{{$comment->comment_user['name']}}</p>
                    <img src="{{asset("image/schedule.svg")}}" style="margin-left: 1%">
                    <p style="text-align: left;margin-left:1px;font-size:15pt;margin-bottom:5px">{{$comment->comment_user['created_at']->format('d.m.y')}}</p>
                </div>
                
            </div>
        </div>
        @endforeach
        
        
        
        
    </section>
    <x-footer />
</body>
</html>