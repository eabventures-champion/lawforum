<?php 
    $oldpart = ''; $c=1; $closure = ''; 
    $freePreviewCount = (int) \App\ReadingLimitSetting::get('free_preview_sections_count', 3);
    $readingLimitEnabled = \App\ReadingLimitSetting::get('reading_limit_enabled', '1') == '1';
?>

<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

    @foreach($allAmendedRegulationArticles as $allAmendedRegulationArticle )    
            <?php 
                $closure = ($oldpart !== '' && $oldpart !== $allAmendedRegulationArticle->part)?"</div></div></div>":"";
                if ($oldpart !== $allAmendedRegulationArticle->part){
                    $c++;
                    echo $closure;
            ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="heading{{$c}}">
                <span style="line-height: 0.7cm;"> 
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse_{{ $c }}" aria-expanded="true" aria-controls="collapse_{{$c}}">
                        <span style="color: blue;">{{($allAmendedRegulationArticle->part == '')? 'Sections':$allAmendedRegulationArticle->part}}</span>
                    </a>
                </span>
            </div>

            <div id="collapse_{{$c}}" class="collapse show" role="tabpanel" aria-labelledby="heading{{$c}}">
                <div class="panel-body" style="padding:0em;">
    <?php }
                        $oldpart = $allAmendedRegulationArticle->part; ?>
                    
                            <ul>
                                <li>
                                <a data-scroll-to="body"
                                data-scroll-focus="body"
                                data-scroll-speed="400"
                                data-scroll-offset="-60" class="amended_regulation_content_link" sid="{{ $allAmendedRegulationArticle->id }}" data-section-index="{{ $loop->iteration }}" href="/new-laws/amended_regulation_acts/content/{{ $allAmendedRegulationArticle->id }}">
                                <span>{{ $allAmendedRegulationArticle->section }}</span>
                                @guest
                                    @if($readingLimitEnabled && $loop->iteration > $freePreviewCount)
                                        <i class="fa-solid fa-lock" style="font-size: 10px; margin-left: 6px; color: #0f766e;" title="Locked for Guests"></i>
                                    @endif
                                @endguest
                                </a>
                            </li>
                        </ul> 
    @endforeach 
            </div>
        </div>
    </div>

</div>
