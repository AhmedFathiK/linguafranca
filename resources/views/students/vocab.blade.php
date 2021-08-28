@extends('layouts.master')

@section('head')
<style>
.vocabs-wrapper, .dicts-wrapper{
    max-width: 1000px;
    margin: 0 auto;
    padding: 15px 0;
}
.vocabs-container, .dicts-container{
    box-shadow: 0 0 0.625rem -0.125rem #d6dee6;
    background-color: white;
    border-radius: 5px;
}
.review-header{
    padding: 10px 30px;
    font-size: 2.25rem;
    line-height: 1.5;
    font-weight: 800;
}
.vocab-summary-progress{
    background: linear-gradient(0deg, #f2f7fd, white);
    padding: 10px 30px;
    overflow-x: auto;
}
.vocab-summary-progress-graphs{
    min-width: 380px;
}
.strength-chart{
    height: 106px;
    width: 87px;
    background-color: white;
    position: relative;
    border-radius: 5px;
    box-shadow: inset 0 0 2px #666e7e;
    overflow: hidden;
    display: inline-block;
}
.words-strength{
    position: absolute;
    bottom: 0;
    width:100%;
}
.word-strength-details{
    text-align: left;
    padding-left: 15px;
    display: none;
}
.vocab-strength-graph-count {
    font-size: 1.875rem;
    line-height: 1.5;
    font-weight: 500;
    color: #252b2f;
}
.vocab-strength-graph-title{
    font-size: 1rem;
    line-height: 1.7;
    font-weight: 500;
    color: #666e7e;
}
.vocab-list{
        padding: 10px 10px;
}
.vocab-list > .col-12{
    
}
.vocab-list .row{
    margin: 0;
}
.vocab-list-header{
    color: #a7b0b7;
    padding: 10px 30px;
    font-weight: 800;
}
.vocab-list-row{
    padding: 15px;
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    cursor: pointer;
}

.vocab-list-row.expanded{
    cursor: initial;
}
.vocab-list-row-arrow{
    margin-right: 10px;
    font-size: 26px;
}
.vocab-list-row.expanded .fa-angle-up, .vocab-list-row .fa-angle-down{
    display: inline-block;
}
.vocab-list-row.expanded .fa-angle-down, .vocab-list-row .fa-angle-up{
    display: none;
}

.vocab-list-row:hover{
    background-color: #f2f7fd;
}
.vocab-list-row.expanded {
    background-color: #f2f7fd;
}

.vocab-list-row-img{
    width: 60px;
    height: 42px;
    overflow: hidden;
    margin-right: 1rem;
    margin-left: 5px;
    
}
.vocab-list-row-img img{
    width: 100%;
    height: 100%;
    border: 1px solid rgba(0,0,0,.1);
    border-radius: 5px;
}
.vocab-list-row-player, .vocab-list-row-example-player{
    color: #116eef;
    font-size: 25px;
    cursor: pointer;
}
@keyframes rotate-player-forward {
  to {
  	-webkit-transform: rotate(120deg);
    -moz-transform: rotate(120deg);
    -o-transform: rotate(120deg);
    -ms-transform: rotate(120deg);
    transform: rotate(120deg);
  
  }
}
@keyframes rotate-player-reverse {
  to {
  	-webkit-transform: rotate(-120deg);
    -moz-transform: rotate(-120deg);
    -o-transform: rotate(-120deg);
    -ms-transform: rotate(-120deg);
    transform: rotate(-120deg);
  
  }
}
.rotated { 
    animation-name: rotate-player-forward;
    animation-duration: 0.3s;
}
.rotated-reverse { 
    animation-name: rotate-player-reverse;
    animation-duration: 0.3s;
}
.vocab-list-row-texts{
    display: flex;
    width: 100%;
    flex-direction: row;
}
.vocab-list-row-word{
    font-weight: bolder;
    width: 50%;
    font-size: 18px;
}
.vocab-list-row-translation{
    font-weight: bolder;
    width: 50%;
    color: #707888;
    font-size: 18px;
}

.vocab-list-row-col-1, .vocab-list-row-col-2{
    display: flex;
    align-items: center;

}
.vocab-list-row-col-3{
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 0;
}

.vocab-list-row .vocab-list-row-example-wrapper,
.vocab-list-row .vocab-list-row-favorite,
.vocab-list-row .vocab-list-row-definition {
    display: none;
}
.vocab-list-row.expanded .vocab-list-row-example-wrapper,
.vocab-list-row.expanded .vocab-list-row-definition{
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    border-top: 1px solid #e1e4e6;
}
.vocab-list-row.expanded .vocab-list-row-favorite{
    display: flex;
    justify-content: center;
    flex-flow: row;
    padding-top: 15px;
}
.vocab-list-row-example-header{
    display: flex;
    align-items: center;
}
.vocab-list-row-example-title{
    color: #2f77dd;
    font-weight: 500;
    font-size: 17px;
    padding-right:5px;
}
/* // Small devices (landscape phones, 576px and up) */
@media (min-width: 576px) { 
    .vocab-list{
        padding: 10px 30px;
    }
    
 }

/* // Medium devices (tablets, 768px and up) */
@media (min-width: 768px) {

}

/* // Large devices (desktops, 992px and up) */
@media (min-width: 992px) { 
    .vocab-list-row-example-wrapper{
        padding-left: 37px;
        padding-top: 15px;
    }
}

/* // X-Large devices (large desktops, 1200px and up) */
@media (min-width: 1200px) {
    .vocab-list-row-strength-bar{
        padding-right: 5px;
        width: 60%;
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }
}

/* // XX-Large devices (larger desktops, 1400px and up) */
@media (min-width: 1400px) {

}

.vocab-list-row-example-texts{
    font-size: 18px;
    font-weight: 800;
}
.vocab-list-row-example-translation{
    color: #707888;
}
.vocab-list-row-strength-bar{
    padding-right: 5px;
    width: calc(60% + 45px);
    display: flex;
    align-items: center;
    justify-content: flex-start;
}
.rating-bars{
    display: flex;
    align-items: flex-end;
    width: 23px;
    justify-content: space-between;
}
.rating-bar-1 {
    display: inline-block;
    width: 5px;
    height: 5px;
    background-color: #dce0e2;
    border-radius: 5px;
}
.rating-bar-2 {
    display: inline-block;
    width: 5px;
    height: 10px;
    background-color: #dce0e2;
    border-radius: 5px;
}
.rating-bar-3 {
    display: inline-block;
    width: 5px;
    height: 15px;
    background-color: #dce0e2;
    border-radius: 5px;
}
.vocab-list-row-strength-bar-title{
    font-size: 18px;
    padding: 0 5px;
}
.vocab-list-row-favourite-star{
    position: relative; 
    height:20px;
    width: 5px;
    margin-right: 25px;
}

.vocab-list-row:hover .far.fa-star{
    visibility: visible;
}
.vocab-list-row-favourite-star.selected .far.fa-star{
    visibility: hidden;
}
.vocab-list-row-favourite-star .fas.fa-star{
    color: orange;
    visibility: hidden;
    position: absolute;
    left:0;
    cursor: pointer;
}
.vocab-list-row-favourite-star.selected .fas.fa-star{
    visibility: visible;
    bottom: 0px;
    left:0px;
}
.vocab-list-row-favourite-star:hover .fas.fa-star{
    visibility: visible;
    font-size: larger;
    bottom: -1px;
    left:-1px;
}
.vocab-list-row-favourite-star .far.fa-star{
    visibility: hidden;
    bottom: 0px;
    left:0px;
}
.vocab-list-row-favourite-star:hover .far.fa-star{
    visibility: hidden;
}

</style>
@endsection

@section('content')
        <!-- Main content -->
        <section class="content">
                <div class="container-fluid">
                    @if ($dictionary)
                        <div class="vocabs-wrapper">
                            <div class="vocabs-container">
                                <div class="row review-header">Your Vocabulary</div>
                                <div class="vocab-summary-progress custom-scroll">
                                    <div class="row vocab-summary-progress-graphs">
                                        <div class="col-4">
                                            <div class="row">
                                                <div class="col-12 col-md-6 text-center text-md-right">
                                                    <a href="{{route("site.student.vocab", ['filter'=> 'weak'])}}">
                                                        <div class="strength-chart">
                                                            <div class="words-strength bg-danger"></div>
                                                        </div>
                                                    </a>
                                                    
                                                </div>
                                                <div class="col-12 col-md-6 word-strength-details text-center text-md-left">
                                                    <div class="vocab-strength-graph-count" style="width: 100%">{{$student_vocabs->weak_words["count"]}}</div>
                                                    <div class="vocab-strength-graph-title" style="width: 100%">Weak words</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="row">
                                                <div class="col-12 col-md-6 text-center text-md-right">
                                                    <a href="{{route("site.student.vocab", ['filter'=> 'medium'])}}">
                                                        <div class="strength-chart">
                                                            <div class="words-strength bg-warning"></div>
                                                        </div>
                                                    </a>
                                                    
                                                </div>
                                                <div class="col-12 col-md-6 word-strength-details text-center text-md-left">
                                                    <div class="vocab-strength-graph-count" style="width: 100%">{{$student_vocabs->medium_words["count"]}}</div>
                                                    <div class="vocab-strength-graph-title" style="width: 100%">Medium words</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="row">
                                                <div class="col-12 col-md-6 text-center text-md-right">
                                                    <a href="{{route("site.student.vocab", ['filter'=> 'strong'])}}">
                                                        <div class="strength-chart">
                                                            <div class="words-strength bg-success"></div>
                                                        </div>
                                                    </a>
                                                    
                                                </div>
                                                <div class="col-12 col-md-6 word-strength-details text-center text-md-left">
                                                    <div class="vocab-strength-graph-count" style="width: 100%">{{$student_vocabs->strong_words["count"]}}</div>
                                                    <div class="vocab-strength-graph-title" style="width: 100%">Strong words</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($student_vocabs->total_words['count'] > 0)
                                    <div class="row vocab-filter padding-30 padding-top-15">
                                        <div class="col-12 col-sm-6">
                                                Filter by: 
                                                <select class="selectpicker form-control" onchange="location = this.value;">
                                                
                                                    <option value="{{route("site.student.vocab", ['dictionary'=> $dictionary->id])}}" {{$student_vocabs->total_words["selected"] . $student_vocabs->total_words["disabled"]}}> All words ({{$student_vocabs->total_words["count"]}})</option>
                                                    <option value="{{route("site.student.vocab", ['dictionary'=> $dictionary->id, 'filter'=> 'favourite'])}}" {{$student_vocabs->favorite_words["selected"] . " " . $student_vocabs->favorite_words["disabled"]}}>Favourites ({{$student_vocabs->favorite_words["count"]}})</option>
                                                    <option value="{{route("site.student.vocab", ['dictionary'=> $dictionary->id, 'filter'=> 'weak'])}}" {{$student_vocabs->weak_words["selected"] . " " . $student_vocabs->weak_words["disabled"]}}>Weak words ({{$student_vocabs->weak_words["count"]}})</option>
                                                    <option value="{{route("site.student.vocab", ['dictionary'=> $dictionary->id, 'filter'=> 'medium'])}}" {{$student_vocabs->medium_words["selected"] . " " . $student_vocabs->medium_words["disabled"]}}>Medium words ({{$student_vocabs->medium_words["count"]}})</option>
                                                    <option value="{{route("site.student.vocab", ['dictionary'=> $dictionary->id, 'filter'=> 'strong'])}}" {{$student_vocabs->strong_words["selected"] . " " . $student_vocabs->strong_words["disabled"]}}>Strong words ({{$student_vocabs->strong_words["count"]}})</option>
                                                    
                                                </select>
                                        </div>
                                        <div class="col-12 col-sm-6 text-center text-sm-right">
                                            <button class="btn btn-primary rounded-button margin-top-25">Review these words</button>
                                        </div>
                                    </div>

                                    <div class="row vocab-list margin-0">
                                        <div class="col-12 vocab-list-header d-none d-xl-block">
                                            <div class="row text-center">
                                                <div class="col-5 vocab-list-row-col-1">Word</div>
                                                <div class="col-4 vocab-list-row-col-2">Translation</div>
                                                <div class="col-3 vocab-list-row-col-3">Word strength</div>
                                            </div>
                                        </div>
                                        @foreach ($student_vocabs->filtered_vocab["words"] as $student_word)
                                            <div class="col-12 vocab-list-row">
                                                <div class="row">
                                                    <div class="col-9 vocab-list-row-col-1">
                                                        @if ($student_word->vocab->example  or $student_word->vocab->definition)
                                                            <div class="vocab-list-row-arrow d-none d-lg-block">
                                                                <i class="fas fa-angle-up"></i>
                                                                <i class="fas fa-angle-down"></i>
                                                            </div>
                                                        @else
                                                            <div class="vocab-list-row-arrow d-none d-lg-block" style="visibility: hidden !important; ">
                                                                <i class="fas fa-angle-up"></i>
                                                                <i class="fas fa-angle-down"></i>
                                                            </div>
                                                        @endif
                                                        <div class="vocab-list-row-img d-none d-md-block">
                                                            @if ($student_word->vocab->image)
                                                                <img src="{{$student_word->vocab->image}}" alt="{{$student_word->vocab->word}}">
                                                            @else
                                                                <img src="{{noImage("preview")}}" alt="{{$student_word->vocab->word}}">
                                                            @endif
                                                            
                                                        </div>
                                                        @if ($student_word->vocab->audio)
                                                            <div class="vocab-list-row-player">
                                                                <i class="fas fa-play-circle"></i>
                                                                <i class="fas fa-pause-circle d-none"></i>
                                                                <audio>
                                                                    <source src="{{$student_word->vocab->audio}}" type="audio/mp3">
                                                                </audio>
                                                            </div>
                                                        @else
                                                            <div class="vocab-list-row-player " style="visibility: hidden;">
                                                                <i class="fas fa-play-circle"></i>
                                                                <i class="fas fa-pause-circle d-none"></i>
                                                            </div>
                                                        @endif
                                                        

                                                        <div class="row vocab-list-row-texts">
                                                            <div class="col-12 col-md-6 vocab-list-row-word">{{$student_word->vocab->word}}</div>
                                                            <div class="col-12 col-md-6 vocab-list-row-translation">{{$student_word->vocab->translation}}</div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-3 vocab-list-row-col-3">
                                                        <div class="vocab-list-row-strength-bar">
                                                            
                                                            @if($student_word->strength < 3)
                                                                <div class="rating-bars">
                                                                    <span class="rating-bar-1 bg-danger"></span>
                                                                    <span class="rating-bar-2"></span>
                                                                    <span class="rating-bar-3"></span>
                                                                </div>
                                                                <span class="vocab-list-row-strength-bar-title d-none d-xl-inline-block"> Weak </span>
                                                            @elseif($student_word->strength < 6)
                                                                <div class="rating-bars">
                                                                    <span class="rating-bar-1 bg-warning"></span>
                                                                    <span class="rating-bar-2 bg-warning"></span>
                                                                    <span class="rating-bar-3"></span>
                                                                </div>
                                                                <span class="vocab-list-row-strength-bar-title d-none d-xl-inline-block"> Medium </span>
                                                            @elseif($student_word->strength > 5)
                                                                <div class="rating-bars">
                                                                    <span class="rating-bar-1 bg-success"></span>
                                                                    <span class="rating-bar-2 bg-success"></span>
                                                                    <span class="rating-bar-3 bg-success"></span>
                                                                </div>
                                                                <span class="vocab-list-row-strength-bar-title d-none d-xl-inline-block"> Strong </span>
                                                            @endif
                                                                
                                                            
                                                            
                                                        </div>
                                                        @if ($student_word->favorite == 1)
                                                            <div class="d-none d-md-inline-block vocab-list-row-favourite-star selected" data-word="{{$student_word->id}}">
                                                                <i class="far fa-star "></i>
                                                                <i class="fas fa-star"></i>
                                                            </div>
                                                        @else
                                                            <div class="d-none d-md-inline-block vocab-list-row-favourite-star" data-word="{{$student_word->id}}">
                                                                <i class="far fa-star "></i>
                                                                <i class="fas fa-star"></i>
                                                            </div>
                                                        @endif
                                                        @if ($student_word->vocab->example or $student_word->vocab->definition)
                                                            <div class="vocab-list-row-arrow d-block d-lg-none">
                                                                <i class="fas fa-angle-up"></i>
                                                                <i class="fas fa-angle-down"></i>
                                                            </div>
                                                        @else
                                                            <div class="vocab-list-row-arrow d-block d-lg-none" style="visibility: hidden;">
                                                                <i class="fas fa-angle-up"></i>
                                                                <i class="fas fa-angle-down"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @if ($student_word->vocab->definition)
                                                        <div class="col-12 vocab-list-row-definition">
                                                            {{$student_word->vocab->definition}}
                                                        </div>
                                                    @endif
                                                    @if ($student_word->vocab->example)
                                                        <div class="col-12 vocab-list-row-example-wrapper">
                                                            <div class="vocab-list-row-example-header">
                                                                <span class="vocab-list-row-example-title">Example</span>
                                                                @if ($student_word->vocab->example_audio)
                                                                    <span class="vocab-list-row-example-player">
                                                                        <i class="fas fa-play-circle"></i>
                                                                        <i class="fas fa-pause-circle d-none"></i>
                                                                        <audio>
                                                                            <source src="{{$student_word->vocab->example_audio}}" type="audio/mp3">
                                                                        </audio>
                                                                    </span>
                                                                @else
                                                                    <span class="vocab-list-row-example-player" style="visibility: hidden;">
                                                                        <i class="fas fa-play-circle"></i>
                                                                        <i class="fas fa-pause-circle d-none"></i>
                                                                        <audio>
                                                                            <source src="{{$student_word->vocab->example_audio}}" type="audio/mp3">
                                                                        </audio>
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <div class="vocab-list-row-example-texts">
                                                                <div class="vocab-list-row-example">
                                                                    {{$student_word->vocab->example}}
                                                                </div>
                                                                <div class="vocab-list-row-example-translation">
                                                                    {{$student_word->vocab->example_translation}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="d-md-none col-12 vocab-list-row-favorite">
                                                        <span class="vocab-list-row-favorite-icon">
                                                            <i class="far fa-star"></i>
                                                        </span>
                                                        <span class="margin-left-5" style="color: #666e7e;">
                                                            Favorites
                                                        </span>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        


                                        
                                    </div>
                                
                                @else
                                    <div class="row">
                                        <div class="col-12 d-flex">
                                            <span class="h2 centered padding-20">You don't have any studied words from this dictionary.</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="dicts-wrapper">
                            <div class="dicts-container container">
                                <div class="row vocab-filter padding-30 padding-top-15">
                                    <div class="col-12 text-center">
                                            <span class="h4">Select A Dictionary:</span> <br><br>
                                            <select class="selectpicker form-control" onchange="location = this.value;">
                                                <option label="Select"></option><option label="Select"></option>
                                                @foreach ($dictionaries as $student_dictionary)
                                                    <option value="{{route("site.student.vocab", ['dictionary' => $student_dictionary->id])}}">{{$student_dictionary->name}}</option>
                                                @endforeach
                                            </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                </div><!-- /.container-fluid -->
        </section>
        
        <!-- /.content -->
@endsection

@section('js-codes')
    <script>
        
        function pause(player) {
            alert("The video has ended");
        }
        $(document).ready(function () {
            
            @if ($dictionary)
                $(".words-strength.bg-danger").delay(1000).animate({"height": "{{$student_vocabs->weak_words["graph_height"]}}%"});
                $(".words-strength.bg-warning").delay(1000).animate({"height": "{{$student_vocabs->medium_words["graph_height"]}}%"});
                $(".words-strength.bg-success").delay(1000).animate({"height": "{{$student_vocabs->strong_words["graph_height"]}}%"});
                $(".word-strength-details").delay(1500).fadeIn(1000);

                $(".vocab-list-row").click(function (e) {
                    if(!$(e.target).is('.fa-play-circle, .fa-pause-circle, .vocab-list-row-player, .fa-star') ){
                        $(".vocab-list-row.expanded").not(this).removeClass("expanded");
                        if ($(this).hasClass("expanded")) {
                            $(this).removeClass("expanded");
                        } else {
                            $(this).addClass("expanded");
                        }
                    }
                    
                })
                $(".vocab-list-row-favourite-star").click(function () {
                    var student_word = $(this).data("word");
                    var star_button = $(this);
                    $.ajax({
                        type:'post',
                        url:'{{route("site.Add.student.favorite.word")}}/' + student_word,
                        data:{
                        '_method'   : "POST",
                        '_token'  : "{{csrf_token()}}"
                        },
                        success: function(Messages){
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    star_button.toggleClass("selected");
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                }else{//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                }
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to add the word to favorites.");
                        } 
                    });
                    
                })
                $(".vocab-list-row-player, .vocab-list-row-example-player").click(function (e) {
                    var player_container = $(this);
                    var player = player_container.find("audio");
                    if (player.prop("paused") == false) {
                        player.trigger("pause");
                        player_container.removeClass("rotated");
                        player_container.addClass("rotated-reverse");
                        
                        setTimeout(function() {
                            player_container.find('.fas.fa-pause-circle').addClass("d-none");
                            player_container.find('.fas.fa-play-circle').removeClass("d-none");
                        }, 200);
                    } else {
                        player.trigger("play");
                        player_container.removeClass("rotated-reverse");
                        player_container.addClass("rotated");
                        setTimeout(function() {
                            player_container.find('.fas.fa-pause-circle').removeClass("d-none");
                            player_container.find('.fas.fa-play-circle').addClass("d-none");
                        }, 200);
                        
                    }
                })
                document.querySelectorAll('audio').forEach(function(el) {
                    el.addEventListener("ended", function() { 
                        var player_container = $(this).closest(".vocab-list-row-player, .vocab-list-row-example-player");
                        console.log($(this));
                        var player = $(this);
                        player_container.removeClass("rotated");
                        player_container.addClass("rotated-reverse");
                        
                        setTimeout(function() {
                            player_container.find('.fas.fa-pause-circle').addClass("d-none");
                            player_container.find('.fas.fa-play-circle').removeClass("d-none");
                        }, 200);

                    }, true);
                })
            @else
                $(".selectpicker").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select"
                });
            @endif
        })
    </script>
@endsection


{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
