@extends('layouts.master')

@section('head')
<style>
    
.module-wrapper, .dicts-wrapper, .tabs{
    max-width: 1000px;
    margin: 0 auto;
    padding: 15px 0;
}
.tabs-links {
    display: flex;
    flex-flow: row;
    align-items: stretch;
    box-shadow: 0 0 0.625rem -0.125rem #d6dee6;
    margin-bottom: -15px;
    background-color: #d9dee3;
    border-radius: 5px 5px 0 0;
}
.tab-link{
    padding: 10px;
    background-color: #d9dee3;
    flex-grow: 1;
    border-radius: 5px 5px 0 0;
    border-bottom: 1px solid white;
    cursor: pointer;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
}
.tab-link.active {
    border-bottom: 3px solid orange;
    background-color: #fff;
}
.tab-content{
    display: none;
}
.module-container, .dicts-container{
    box-shadow: 0 0 0.625rem -0.125rem #d6dee6;
    background-color: white;
    border-radius: 0 0 5px 5px;
}
.module-header{
    padding: 10px 30px;
    font-size: 2.25rem;
    line-height: 1.5;
    font-weight: 800;
}
.module-summary-progress{
    background: linear-gradient(0deg, #f2f7fd, white);
    padding: 10px 30px;
    overflow-x: auto;
}
.module-summary-progress-graphs{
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
.strength-graph{
    position: absolute;
    bottom: 0;
    width:100%;
}
.strength-graph-details{
    text-align: left;
    padding-left: 15px;
    display: none;
}
.strength-graph-count {
    font-size: 1.875rem;
    line-height: 1.5;
    font-weight: 500;
    color: #252b2f;
}
.strength-graph-title{
    font-size: 1rem;
    line-height: 1.7;
    font-weight: 500;
    color: #666e7e;
}
.vocab-list{
        padding: 10px 10px;
}
.module-list > .col-12{
    
}
.module-list .row{
    margin: 0;
}
.module-list-header{
    color: #a7b0b7;
    padding: 10px 30px;
    font-weight: 800;
}
.module-list-row{
    padding: 15px;
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    cursor: pointer;
}

.module-list-row.expanded{
    cursor: initial;
}
.module-list-row-arrow{
    margin-right: 10px;
    font-size: 26px;
}
.module-list-row.expanded .fa-angle-up, .module-list-row .fa-angle-down{
    display: inline-block;
}
.module-list-row.expanded .fa-angle-down, .module-list-row .fa-angle-up{
    display: none;
}

.module-list-row:hover{
    background-color: #f2f7fd;
}
.module-list-row.expanded {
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
.module-list-row-player{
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
.module-list-row-texts{
    display: flex;
    width: 100%;
    flex-direction: row;
}
.vocab-list-row-word, .module-list-row-grammar-rule-name{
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

.module-list-row-col-1, .module-list-row-col-2{
    display: flex;
    align-items: center;

}
.module-list-row-col-3{
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 0;
}

.module-list-row .vocab-list-row-example-wrapper,
.module-list-row .module-list-row-favorite,
.module-list-row .vocab-list-row-definition-wrapper,
.module-list-row .grammar-list-row-lessons-wrapper {
    display: none;
}
.module-list-row.expanded .vocab-list-row-example-wrapper,
.module-list-row.expanded .vocab-list-row-definition-wrapper,
.module-list-row.expanded .grammar-list-row-lessons-wrapper
{
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    border-top: 1px solid #e1e4e6;
}
.module-list-row.expanded .vocab-list-row-definition-wrapper, 
.module-list-row.expanded .grammar-list-row-lessons-wrapper
{
    border: 0;
}
.module-list-row.expanded .module-list-row-favorite{
    display: flex;
    justify-content: center;
    flex-flow: row;
    padding-top: 15px;
}
.vocab-list-row-example-header{
    display: flex;
    align-items: center;
}
.vocab-list-row-example-title, .vocab-list-row-definition-title, .grammar-list-row-lessons-title{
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
    .vocab-list-row-example-wrapper, .vocab-list-row-definition-wrapper,
    .vocab-list-row-example-wrapper, .grammar-list-row-lessons-wrapper{
        padding-left: 37px;
        padding-top: 15px;
    }
}

/* // X-Large devices (large desktops, 1200px and up) */
@media (min-width: 1200px) {
    .module-list-row-strength-bar{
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

.vocab-list-row-example-texts, .vocab-list-row-definition-text, .grammar-list-row-lesson-text{
    font-size: 18px;
    font-weight: 800;
}
.vocab-list-row-example-translation{
    color: #707888;
}
.module-list-row-strength-bar{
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
.module-list-row-strength-bar-title{
    font-size: 18px;
    padding: 0 5px;
}
.module-list-row-favourite-star{
    position: relative; 
    height:20px;
    width: 5px;
    margin-right: 25px;
}

.module-list-row:hover .far.fa-star{
    visibility: visible;
}
.module-list-row-favourite-star.selected .far.fa-star{
    visibility: hidden;
}
.module-list-row-favourite-star .fas.fa-star{
    color: orange;
    visibility: hidden;
    position: absolute;
    left:0;
    cursor: pointer;
}
.module-list-row-favourite-star.selected .fas.fa-star{
    visibility: visible;
    bottom: 0px;
    left:0px;
}
.module-list-row-favourite-star:hover .fas.fa-star{
    visibility: visible;
    font-size: larger;
    bottom: -1px;
    left:-1px;
}
.module-list-row-favourite-star .far.fa-star{
    visibility: hidden;
    bottom: 0px;
    left:0px;
}
.module-list-row-favourite-star.fixed .far.fa-star{
    visibility: visible;
}
.module-list-row-favourite-star:hover .far.fa-star{
    visibility: hidden;
}

</style>
@endsection

@section('content')
        <!-- Main content -->
        <section class="content">
                <div class="container-fluid">
                    @if ($dictionary)
                        <div class="tabs">
                            <div class="tabs-links">
                                <div class="tab-link default" data-tab="vocab">Vocabulary</div>
                                <div class="tab-link" data-tab="grammar">Grammar</div>
                            </div>
                            {{--#################################### Vocab ###############################################--}}
                                <div id="vocab" class="module-wrapper tab-content">
                                    <div class="module-container">
                                        <div class="row module-header">Your Vocabulary</div>
                                        <div class="module-summary-progress custom-scroll">
                                            <div class="row module-summary-progress-graphs">
                                                <div class="col-4">
                                                    <div class="row student-words-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", [ 'dictionary'=> $dictionary->id, 'filter'=> 'weak'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-danger"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_vocabs->weak_words["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Weak words</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row student-words-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'filter'=> 'medium'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-warning"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_vocabs->medium_words["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Medium words</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row student-words-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'filter'=> 'strong'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-success"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_vocabs->strong_words["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Strong words</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($student_vocabs->total_words['count'] > 0)
                                            <div class="row module-filter padding-30 padding-top-15">
                                                <div class="col-12 col-sm-6">
                                                        Filter by: 
                                                        <select class="selectpicker form-control" onchange="location = this.value;">
                                                        
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "vocab"])}}" {{$student_vocabs->total_words["selected"] . $student_vocabs->total_words["disabled"]}}> All words ({{$student_vocabs->total_words["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "vocab", 'filter'=> 'favourite'])}}" {{$student_vocabs->favorite_words["selected"] . " " . $student_vocabs->favorite_words["disabled"]}}>Favourites ({{$student_vocabs->favorite_words["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "vocab", 'filter'=> 'weak'])}}" {{$student_vocabs->weak_words["selected"] . " " . $student_vocabs->weak_words["disabled"]}}>Weak words ({{$student_vocabs->weak_words["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "vocab", 'filter'=> 'medium'])}}" {{$student_vocabs->medium_words["selected"] . " " . $student_vocabs->medium_words["disabled"]}}>Medium words ({{$student_vocabs->medium_words["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "vocab", 'filter'=> 'strong'])}}" {{$student_vocabs->strong_words["selected"] . " " . $student_vocabs->strong_words["disabled"]}}>Strong words ({{$student_vocabs->strong_words["count"]}})</option>
                                                            
                                                        </select>
                                                </div>
                                                <div class="col-12 col-sm-6 text-center text-sm-right">
                                                    <a href="{{route("site.review.student.vocab", ["dictionary"=> $dictionary->id])}}">
                                                        <button class="btn btn-primary rounded-button margin-top-25">Review these words</button>
                                                    </a>
                                                    
                                                </div>
                                            </div>

                                            <div class="row module-list margin-0">
                                                <div class="col-12 module-list-header d-none d-xl-block">
                                                    <div class="row text-center">
                                                        <div class="col-5 module-list-row-col-1">Word</div>
                                                        <div class="col-4 module-list-row-col-2">Translation</div>
                                                        <div class="col-3 module-list-row-col-3">Word strength</div>
                                                    </div>
                                                </div>
                                                @foreach ($student_vocabs->filtered_vocab["words"] as $student_word)
                                                    <div class="col-12 module-list-row">
                                                        <div class="row">
                                                            <div class="col-9 module-list-row-col-1">
                                                                @if ($student_word->vocab->example  or $student_word->vocab->definition)
                                                                    <div class="module-list-row-arrow d-none d-lg-block">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                @else
                                                                    <div class="module-list-row-arrow d-none d-lg-block" style="visibility: hidden !important; ">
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
                                                                    <div class="module-list-row-player">
                                                                        <i class="fas fa-play-circle"></i>
                                                                        <i class="fas fa-pause-circle d-none"></i>
                                                                        <audio>
                                                                            <source src="{{$student_word->vocab->audio}}" type="audio/mp3">
                                                                        </audio>
                                                                    </div>
                                                                @else
                                                                    <div class="module-list-row-player " style="visibility: hidden;">
                                                                        <i class="fas fa-play-circle"></i>
                                                                        <i class="fas fa-pause-circle d-none"></i>
                                                                    </div>
                                                                @endif
                                                                

                                                                <div class="row module-list-row-texts">
                                                                    <div class="col-12 col-md-6 vocab-list-row-word">
                                                                        <span dir="{{textFormatter($student_word->vocab->word)["dir"]}}">
                                                                            {{textFormatter($student_word->vocab->word)["text"]}}
                                                                        </span>
                                                                    </div>
                                                                    <div class="col-12 col-md-6 vocab-list-row-translation">
                                                                        <span dir="{{textFormatter($student_word->vocab->translation)["dir"]}}">
                                                                            {{textFormatter($student_word->vocab->translation)["text"]}}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-3 module-list-row-col-3">
                                                                <div class="module-list-row-strength-bar">
                                                                    
                                                                    @if($student_word->strength < 3)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-danger"></span>
                                                                            <span class="rating-bar-2"></span>
                                                                            <span class="rating-bar-3"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Weak </span>
                                                                    @elseif($student_word->strength < 6)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-warning"></span>
                                                                            <span class="rating-bar-2 bg-warning"></span>
                                                                            <span class="rating-bar-3"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Medium </span>
                                                                    @elseif($student_word->strength > 5)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-success"></span>
                                                                            <span class="rating-bar-2 bg-success"></span>
                                                                            <span class="rating-bar-3 bg-success"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Strong </span>
                                                                    @endif
                                                                        
                                                                    
                                                                    
                                                                </div>
                                                                {{--favourite words star--}}
                                                                @if ($student_word->favorite == 1)
                                                                    <div class="d-none d-md-inline-block module-list-row-favourite-star selected" data-word="{{$student_word->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </div>
                                                                @else
                                                                    <div class="d-none d-md-inline-block module-list-row-favourite-star" data-word="{{$student_word->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </div>
                                                                @endif
                                                                {{--Determine to show the epansion arrow or no depending on the existence of word definition or example--}}
                                                                @if ($student_word->vocab->example or $student_word->vocab->definition)
                                                                    <div class="module-list-row-arrow d-block d-lg-none">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                @else
                                                                    <div class="module-list-row-arrow d-block d-lg-none" style="visibility: hidden;">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            @if ($student_word->vocab->definition)
                                                                <div class="col-12 vocab-list-row-definition-wrapper">
                                                                    <span class="vocab-list-row-definition-title">Definition</span>
                                                                    <div class="vocab-list-row-definition-text">
                                                                        <span dir="{{textFormatter($student_word->vocab->definition)["dir"]}}">
                                                                            {{textFormatter($student_word->vocab->definition)["text"]}}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if ($student_word->vocab->example)
                                                                <div class="col-12 vocab-list-row-example-wrapper">
                                                                    <div class="vocab-list-row-example-header">
                                                                        <span class="vocab-list-row-example-title">Example</span>
                                                                        @if ($student_word->vocab->example_audio)
                                                                            <span class="module-list-row-player">
                                                                                <i class="fas fa-play-circle"></i>
                                                                                <i class="fas fa-pause-circle d-none"></i>
                                                                                <audio>
                                                                                    <source src="{{$student_word->vocab->example_audio}}" type="audio/mp3">
                                                                                </audio>
                                                                            </span>
                                                                        @else
                                                                            <span class="module-list-row-player" style="visibility: hidden;">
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
                                                                            <span dir="{{textFormatter($student_word->vocab->example)["dir"]}}">
                                                                                {{textFormatter($student_word->vocab->example)["text"]}}
                                                                            </span>
                                                                        </div>
                                                                        <div  class="vocab-list-row-example-translation">
                                                                            <span dir="{{textFormatter($student_word->vocab->example_translation)["dir"]}}">
                                                                                {{textFormatter($student_word->vocab->example_translation)["text"]}}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            
                                                            <div class="d-md-none col-12 module-list-row-favorite">
                                                                {{--favourite words star--}}
                                                                @if ($student_word->favorite == 1)
                                                                    <span class="module-list-row-favourite-star selected " data-word="{{$student_word->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </span>
                                                                @else
                                                                    <span class="module-list-row-favourite-star fixed" data-word="{{$student_word->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </span>
                                                                @endif
                                                                <span style="color: #666e7e;margin-left:-5px;">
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
                            {{--################################## End Vocab #############################################--}}


                            {{--################################## Grammar ###############################################--}}
                                <div id="grammar" class="module-wrapper tab-content">
                                    <div class="module-container">
                                        <div class="row module-header">Studied Grammar Rules</div>
                                        <div class="module-summary-progress custom-scroll">
                                            <div class="row module-summary-progress-graphs">
                                                <div class="col-4">
                                                    <div class="row student-grammar-rules-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", [ 'dictionary'=> $dictionary->id, 'filter'=> 'weak'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-danger"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_grammar_rules->weak_rules["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Weak rules</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row student-grammar-rules-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'filter'=> 'medium'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-warning"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_grammar_rules->medium_rules["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Medium rules</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row student-grammar-rules-graph">
                                                        <div class="col-12 col-md-6 text-center text-md-right">
                                                            <a href="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'filter'=> 'strong'])}}">
                                                                <div class="strength-chart">
                                                                    <div class="strength-graph bg-success"></div>
                                                                </div>
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="col-12 col-md-6 strength-graph-details text-center text-md-left">
                                                            <div class="strength-graph-count" style="width: 100%">{{$student_grammar_rules->strong_rules["count"]}}</div>
                                                            <div class="strength-graph-title" style="width: 100%">Strong rules</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($student_grammar_rules->total_rules['count'] > 0)
                                            <div class="row module-filter padding-30 padding-top-15">
                                                <div class="col-12 col-sm-6">
                                                        Filter by: 
                                                        <select class="selectpicker form-control" onchange="location = this.value;">
                                                        
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "grammar"])}}" {{$student_grammar_rules->total_rules["selected"] . $student_grammar_rules->total_rules["disabled"]}}> All rules ({{$student_grammar_rules->total_rules["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "grammar", 'filter'=> 'favourite'])}}" {{$student_grammar_rules->favorite_rules["selected"] . " " . $student_grammar_rules->favorite_rules["disabled"]}}>Favourites ({{$student_grammar_rules->favorite_rules["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "grammar", 'filter'=> 'weak'])}}" {{$student_grammar_rules->weak_rules["selected"] . " " . $student_grammar_rules->weak_rules["disabled"]}}>Weak rules ({{$student_grammar_rules->weak_rules["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "grammar", 'filter'=> 'medium'])}}" {{$student_grammar_rules->medium_rules["selected"] . " " . $student_grammar_rules->medium_rules["disabled"]}}>Medium rules ({{$student_grammar_rules->medium_rules["count"]}})</option>
                                                            <option value="{{route("site.student.review", ['dictionary'=> $dictionary->id, 'module' => "grammar", 'filter'=> 'strong'])}}" {{$student_grammar_rules->strong_rules["selected"] . " " . $student_grammar_rules->strong_rules["disabled"]}}>Strong rules ({{$student_grammar_rules->strong_rules["count"]}})</option>
                                                            
                                                        </select>
                                                </div>
                                                <div class="col-12 col-sm-6 text-center text-sm-right">
                                                    <a href="{{route("site.review.student.grammar", ["dictionary"=> $dictionary->id])}}">
                                                        <button class="btn btn-primary rounded-button margin-top-25">Review these rules</button>
                                                    </a>
                                                    
                                                </div>
                                            </div>

                                            <div class="row module-list margin-0">
                                                <div class="col-12 module-list-header d-none d-xl-block">
                                                    <div class="row text-center">
                                                        <div class="col-9 module-list-row-col-1">Rule</div>
                                                        <div class="col-3 module-list-row-col-3">Rule strength</div>
                                                    </div>
                                                </div>
                                                @foreach ($student_grammar_rules->filtered_rules["rules"] as $student_rule)
                                                    <div class="col-12 module-list-row">
                                                        <div class="row">
                                                            <div class="col-9 module-list-row-col-1">
                                                                {{--  @if ($student_rule->course_lessons) --}}
                                                                    <div class="module-list-row-arrow d-none d-lg-block">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                {{--  @else
                                                                    <div class="module-list-row-arrow d-none d-lg-block" style="visibility: hidden; ">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                @endif --}}
                                                                
                                                                <div class="row module-list-row-texts">
                                                                    <div class="col-12 col-md-6 module-list-row-grammar-rule-name">
                                                                        <span dir="{{textFormatter($student_rule->grammar->name)["dir"]}}">
                                                                            {{$student_rule->grammar->name}}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                
                                                            </div>
                                                            <div class="col-3 module-list-row-col-3">
                                                                <div class="module-list-row-strength-bar">
                                                                    
                                                                    @if($student_rule->strength < 3)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-danger"></span>
                                                                            <span class="rating-bar-2"></span>
                                                                            <span class="rating-bar-3"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Weak </span>
                                                                    @elseif($student_rule->strength < 6)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-warning"></span>
                                                                            <span class="rating-bar-2 bg-warning"></span>
                                                                            <span class="rating-bar-3"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Medium </span>
                                                                    @elseif($student_rule->strength > 5)
                                                                        <div class="rating-bars">
                                                                            <span class="rating-bar-1 bg-success"></span>
                                                                            <span class="rating-bar-2 bg-success"></span>
                                                                            <span class="rating-bar-3 bg-success"></span>
                                                                        </div>
                                                                        <span class="module-list-row-strength-bar-title d-none d-xl-inline-block"> Strong </span>
                                                                    @endif
                                                                        
                                                                    
                                                                    
                                                                </div>

                                                                {{--favourite rules star--}}
                                                                @if ($student_rule->favorite == 1)
                                                                    <div class="d-none d-md-inline-block module-list-row-favourite-star selected" data-rule="{{$student_rule->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </div>
                                                                @else
                                                                    <div class="d-none d-md-inline-block module-list-row-favourite-star" data-rule="{{$student_rule->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </div>
                                                                @endif
                                                                
                                                                {{--  @if ($student_rule->course_lessons) --}}
                                                                    <div class="module-list-row-arrow d-block d-lg-none">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                {{-- @else
                                                                    <div class="module-list-row-arrow d-block d-lg-none" style="visibility: hidden;">
                                                                        <i class="fas fa-angle-up"></i>
                                                                        <i class="fas fa-angle-down"></i>
                                                                    </div>
                                                                @endif --}}
                                                            </div>
                                                            {{-- @if ($student_rule->course_lessons) --}}
                                                                <div class="col-12 grammar-list-row-lessons-wrapper">
                                                                    <span class="grammar-list-row-lessons-title">Lessons</span>
                                                                    <div class="grammar-list-row-lesson-text">
                                                                        <span dir="ltr">
                                                                            lessons
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            {{-- @endif --}}

                                                            {{--favourite words star--}}
                                                            <div class="d-md-none col-12 module-list-row-favorite">
                                                                @if ($student_rule->favorite == 1)
                                                                    <span class="module-list-row-favourite-star selected " data-rule="{{$student_rule->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </span>
                                                                @else
                                                                    <span class="module-list-row-favourite-star fixed" data-rule="{{$student_rule->id}}">
                                                                        <i class="far fa-star "></i>
                                                                        <i class="fas fa-star"></i>
                                                                    </span>
                                                                @endif
                                                                <span style="color: #666e7e;margin-left:-5px;">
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
                                                    <span class="h2 centered padding-20">You don't have any studied grammar rules here.</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            {{--################################ End Grammar #############################################--}}

                        </div>
                    @else
                        <div class="dicts-wrapper">
                            <div class="dicts-container container">
                                <div class="row module-filter padding-30 padding-top-15">
                                    <div class="col-12 text-center">
                                            <span class="h4">Select A Dictionary:</span> <br><br>
                                            <select class="selectpicker form-control" onchange="location = this.value;">
                                                <option label="Select"></option><option label="Select"></option>
                                                @foreach ($dictionaries as $student_dictionary)
                                                    <option value="{{route("site.student.review", ['dictionary' => $student_dictionary->id])}}">{{$student_dictionary->name}}</option>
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
        
        $(document).ready(function () {
            @if ($dictionary)

                /////////////////// {{--Tabs--}} ///////////////////
                    $(".tab-link").click(function (e) {
                        if(!$(e.target).is('.tab-link.active') ){
                            // {{--switch tabs--}}
                            $(".tab-link").removeClass("active");
                            $(this).addClass("active");

                            // {{--show tab content--}}
                            var tab_content_id = $(this).data("tab");
                            var triggered_tab_content = $("#" + tab_content_id);
                            
                            
                            //{{--change link to the new tab only if it's clicked by the student and not if the click is dynamically triggered--}}
                            if (e.originalEvent !== undefined){
                                history.replaceState('','', '{{route("site.student.review", ["dictionary" => $dictionary->id])}}/' + tab_content_id);
                            }

                            $(".tab-content").hide();
                            triggered_tab_content.show();

                            // {{--animate words strength graphs--}}
                            $(".strength-graph").height("0");
                            $(".strength-graph-details").hide();

                            $(".student-words-graph .strength-graph.bg-danger").delay(1000).animate({"height": "{{$student_vocabs->weak_words['graph_height']}}%"});
                            $(".student-words-graph .strength-graph.bg-warning").delay(1000).animate({"height": "{{$student_vocabs->medium_words['graph_height']}}%"});
                            $(".student-words-graph .strength-graph.bg-success").delay(1000).animate({"height": "{{$student_vocabs->strong_words['graph_height']}}%"});

                            $(".student-grammar-rules-graph .strength-graph.bg-danger").delay(1000).animate({"height": "{{$student_grammar_rules->weak_rules['graph_height']}}%"});
                            $(".student-grammar-rules-graph .strength-graph.bg-warning").delay(1000).animate({"height": "{{$student_grammar_rules->medium_rules['graph_height']}}%"});
                            $(".student-grammar-rules-graph .strength-graph.bg-success").delay(1000).animate({"height": "{{$student_grammar_rules->strong_rules['graph_height']}}%"});
                            
                            $(".strength-graph-details").delay(1500).fadeIn(1000);
                        }
                    });

                    //{{--to switch to the tab depending on the page link--}}
                    @if($module)
                        $(".tab-link[data-tab={{$module}}]").trigger("click");
                    @else
                    
                        $(".tab-link.default").trigger("click");
                    @endif
                /////////////////// {{--End Tabs--}} ///////////////

                ///////////////// {{--accordion rows--}} /////////////
                    $(".module-list-row").click(function (e) {
                        if(!$(e.target).is('.fa-play-circle, .fa-pause-circle, .module-list-row-player, .fa-star') ){
                            $(".module-list-row.expanded").not(this).removeClass("expanded");
                            if ($(this).hasClass("expanded")) {
                                $(this).removeClass("expanded");
                            } else {
                                $(this).addClass("expanded");
                            }
                        }
                        
                    })
                /////////////// {{--End accordion rows--}} ///////////

                /////////////////// {{--Vocab--}} ///////////////////
                    //{{--farvourite star buttons--}}
                    $("#vocab .module-list-row-favourite-star").click(function () {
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
                /////////////////// {{--End Vocab--}} ///////////////


                ///////////////////// {{--Grammar--}} /////////////////

                    $("#grammar .module-list-row-favourite-star").click(function () {   
                            var student_rule = $(this).data("rule");
                            var star_button = $(this);
                            $.ajax({
                                type:'post',
                                url:'{{route("site.Add.student.favorite.grammar.rule")}}/' + student_rule,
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
                                    toastr.error("Failed to add the rule to favorites.");
                                } 
                            });
                            
                    })
                /////////////////// {{--End Grammar--}} ///////////////


                /////////////////// {{--Custom Player--}} ///////////////
                    $(".module-list-row-player").click(function (e) {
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
                            var player_container = $(this).closest(".module-list-row-player");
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
                ///////////////// {{--End Custom Player--}} /////////////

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
