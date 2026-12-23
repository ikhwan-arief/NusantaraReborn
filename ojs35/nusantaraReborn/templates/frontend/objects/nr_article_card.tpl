{**
 * NusantaraReborn theme for OJS 3.5 — article card used on the homepage (latest articles) and on the article page (related articles).
 * Expects $nrItem from NusantaraRebornThemePlugin::articleCard() (OJS 3.5); $nrCardFull adds flags, dates, all galleys (PDF, HTML, EPUB, XML, etc.),
 * corresponding-author indicator, and DOI.
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 *}
{assign var=nrCardArticle value=$nrItem.article}
{assign var=nrCardPublication value=$nrItem.publication}
{if $nrItem.issue}{assign var=nrCardIssue value=$nrItem.issue}{/if}
{capture assign=nrCardUrl}{url page="article" op="view" path=$nrCardArticle->getBestId()}{/capture}
{capture assign=nrCorrTitle}{translate key="plugins.themes.nusantaraReborn.article.correspondingAuthor"}{/capture}
<li class="nr_card">
    <a class="nr_card_media" href="{$nrCardUrl}" tabindex="-1" aria-hidden="true">
        {if $nrItem.coverUrl}
            <img src="{$nrItem.coverUrl|escape}" alt="" loading="lazy" decoding="async">
        {else}
            <span class="nr_card_placeholder"><span class="fa fa-file-text-o"></span></span>
        {/if}
        {if $nrItem.sectionTitle}<span class="nr_card_badge">{$nrItem.sectionTitle|escape}</span>{/if}
    </a>
    <div class="nr_card_body">
        <h3 class="nr_card_title"><a id="nr-card-{$nrCardArticle->getId()}" href="{$nrCardUrl}">{$nrCardPublication->getLocalizedTitle(null, 'html')|strip_unsafe_html}</a></h3>
        <div class="nr_card_authors">
            {foreach from=$nrItem.authors item=nrAuthor name=nrCardAuthors}
                <span class="nr_card_author">{$nrAuthor.name|escape}{if $nrAuthor.isPrimary}<sup class="nr_corr_mark" title="{$nrCorrTitle|escape}" aria-label="{$nrCorrTitle|escape}">*</sup>{/if}{if $nrCardFull && $nrAuthor.affText}<sup>{if $nrAuthor.isPrimary},{/if}{$nrAuthor.affText|escape}</sup>{/if}</span>{if !$smarty.foreach.nrCardAuthors.last}, {/if}
            {/foreach}
        </div>
        <div class="nr_card_meta">
            {if $nrCardIssue}<span>{$nrCardIssue->getIssueIdentification()|strip_tags}</span>{/if}
            {if $nrCardPublication->getData('pages')}<span>{translate key="plugins.themes.nusantaraReborn.article.pagesShort" pages=$nrCardPublication->getData('pages')}</span>{/if}
            {if $nrCardFull && $nrCardPublication->getData('datePublished')}<span>{translate key="submissions.published"}: <time datetime="{$nrCardPublication->getData('datePublished')|date_format:"Y-m-d"}">{$nrCardPublication->getData('datePublished')|date_format:$dateFormatLong}</time></span>{/if}
        </div>
        {if ($nrItem.galleys && $nrItem.galleys|@count) || ($nrCardFull && $nrItem.doi)}
            <div class="nr_card_actions">
                {if $nrItem.galleys && $nrItem.galleys|@count}
                    <div class="nr_card_galleys">
                        {foreach from=$nrItem.galleys item=nrGalleyItem}
                            <a class="nr_btn {if $nrGalleyItem.isPdf}nr_btn_primary{else}nr_btn_outline{/if} nr_btn_small nr_galley_btn" href="{if $nrGalleyItem.remoteUrl}{$nrGalleyItem.remoteUrl|escape}{else}{url page="article" op="view" path=$nrCardArticle->getBestId()|to_array:$nrGalleyItem.bestId}{/if}"{if $nrGalleyItem.remoteUrl} target="_blank" rel="noopener"{/if} aria-describedby="nr-card-{$nrCardArticle->getId()}"><span class="fa {$nrGalleyItem.icon|escape}" aria-hidden="true"></span><span>{$nrGalleyItem.label|escape}</span></a>
                        {/foreach}
                    </div>
                {/if}
                {if $nrCardFull && $nrItem.doi && $nrItem.doiUrl}<a class="nr_card_doi" href="{$nrItem.doiUrl|escape}" rel="noopener"><span class="nr_doi_icon" aria-hidden="true">doi</span>{$nrItem.doi|escape}</a>{/if}
            </div>
        {/if}
    </div>
</li>
