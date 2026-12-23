{**
 * NusantaraReborn theme for OJS 3.5 — article summary used in issue table of contents, search results and categories.
 * On issue pages ($nrInIssueToc), displays corresponding-author markers, optional author affiliations with country flags,
 * all available galley formats (PDF, HTML, EPUB, XML, DOCX, etc.) and optional per-article View / Download statistics.
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Derived from templates/frontend/objects/article_summary.tpl:
 * Copyright (c) 2014-2021 Simon Fraser University. Copyright (c) 2003-2021 John Willinsky.
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE-GPL-3.0.txt.
 *}
{assign var=publication value=$article->getCurrentPublication()}
{assign var=articlePath value=$publication->getData('urlPath')|default:$article->getId()}
{if !$heading}
	{assign var="heading" value="h2"}
{/if}

{assign var="showAuthor" value=false}
{if (!$section.hideAuthor && $publication->getData('hideAuthor') == \APP\submission\Submission::AUTHOR_TOC_DEFAULT) || $publication->getData('hideAuthor') == \APP\submission\Submission::AUTHOR_TOC_SHOW}
	{assign var="showAuthor" value=true}
{/if}

{assign var=nrTocItem value=null}
{if !empty($nrInIssueToc) && $nrIssueArticles && isset($nrIssueArticles[$article->getId()])}
	{assign var=nrTocItem value=$nrIssueArticles[$article->getId()]}
{/if}
{capture assign=nrCorrTitle}{translate key="plugins.themes.nusantaraReborn.article.correspondingAuthor"}{/capture}

<div class="obj_article_summary nr_toc_item">
	{if $publication->getLocalizedData('coverImage')}
		<div class="cover nr_toc_cover">
			<a {if $journal}href="{url router=\PKP\core\PKPApplication::ROUTE_PAGE journal=$journal->getPath() page="article" op="view" path=$articlePath}"{else}href="{url router=\PKP\core\PKPApplication::ROUTE_PAGE page="article" op="view" path=$articlePath}"{/if} class="file" tabindex="-1" aria-hidden="true">
				{assign var="coverImage" value=$publication->getLocalizedData('coverImage')}
				<img
					src="{$publication->getLocalizedCoverImageUrl($article->getData('contextId'))|escape}"
					alt="{$coverImage.altText|escape|default:''}"
					loading="lazy"
					decoding="async"
				>
			</a>
		</div>
	{/if}

	<div class="nr_toc_body">
		<div class="nr_toc_top">
			<{$heading} class="title nr_toc_title">
				<a id="article-{$article->getId()}" {if $journal}href="{url router=\PKP\core\PKPApplication::ROUTE_PAGE journal=$journal->getPath() page="article" op="view" path=$articlePath}"{else}href="{url router=\PKP\core\PKPApplication::ROUTE_PAGE page="article" op="view" path=$articlePath}"{/if}>
					{if $currentContext}
						{$publication->getLocalizedTitle(null, 'html')|strip_unsafe_html}
						{assign var=localizedSubtitle value=$publication->getLocalizedSubtitle(null, 'html')|strip_unsafe_html}
						{if $localizedSubtitle}
							<span class="subtitle">{$localizedSubtitle}</span>
						{/if}
					{else}
						{$publication->getLocalizedFullTitle(null, 'html')|strip_unsafe_html}
						<span class="subtitle">{$journal->getLocalizedName()|escape}</span>
					{/if}
				</a>
			</{$heading}>
			{assign var=submissionPages value=$publication->getData('pages')}
			{if $submissionPages}
				<span class="pages nr_toc_pages">{translate key="plugins.themes.nusantaraReborn.article.pagesShort" pages=$submissionPages|escape}</span>
			{/if}
		</div>

		{assign var=submissionDatePublished value=$publication->getData('datePublished')}
		{if $showAuthor || ($submissionDatePublished && $showDatePublished)}
			<div class="meta nr_toc_meta">
				{if $showAuthor}
					{if $nrTocItem && $nrTocItem.authors}
						<div class="authors nr_toc_authors">
							{foreach from=$nrTocItem.authors item=nrAuthor name=nrTocAuthors}
								<span class="nr_toc_author"><span class="nr_toc_author_name">{$nrAuthor.name|escape}</span>{if $nrAuthor.isPrimary}<sup class="nr_corr_mark" title="{$nrCorrTitle|escape}" aria-label="{$nrCorrTitle|escape}">*</sup>{/if}{if $nrShowIssueAuthorAffiliations && $nrAuthor.affText}<sup>{if $nrAuthor.isPrimary},{/if}{$nrAuthor.affText|escape}</sup>{/if}{if $nrShowIssueAuthorAffiliations && $nrAuthor.flag} <span class="nr_flag" role="img" aria-label="{$nrAuthor.country|escape}" title="{$nrAuthor.country|escape}">{$nrAuthor.flag}</span>{/if}</span>{if !$smarty.foreach.nrTocAuthors.last}, {/if}
							{/foreach}
						</div>
						{if $nrShowIssueAuthorAffiliations && $nrTocItem.affiliations}
							<ol class="nr_toc_affiliations">
								{foreach from=$nrTocItem.affiliations item=nrAff}
									<li>{if $nrTocItem.affiliations|@count > 1}<span class="nr_aff_num">{$nrAff.index}</span>{/if}<span>{$nrAff.name|escape}</span>{if $nrAff.flag} <span class="nr_flag" role="img" aria-label="{$nrAff.country|escape}" title="{$nrAff.country|escape}">{$nrAff.flag}</span>{/if}</li>
								{/foreach}
							</ol>
						{/if}
					{else}
						<div class="authors nr_toc_authors">
							{$publication->getAuthorString($authorUserGroups)|escape}
						</div>
					{/if}
				{/if}

				{if $showDatePublished && $submissionDatePublished}
					<div class="published nr_toc_published">
						{translate key="submissions.published"}: <time datetime="{$submissionDatePublished|date_format:"Y-m-d"}">{$submissionDatePublished|date_format:$dateFormatShort}</time>
					</div>
				{/if}
			</div>
		{/if}

		{assign var=nrHasTocGalleys value=false}
		{if !$hideGalleys}
			{if $nrTocItem}
				{if $nrTocItem.galleys && $nrTocItem.galleys|@count}{assign var=nrHasTocGalleys value=true}{/if}
			{elseif $publication->getData('galleys') && $publication->getData('galleys')|@count}
				{assign var=nrHasTocGalleys value=true}
			{/if}
		{/if}
		{assign var=nrShowTocFooter value=false}
		{if $nrHasTocGalleys}{assign var=nrShowTocFooter value=true}{/if}
		{if $nrTocItem && ($nrTocItem.doiUrl || ($nrShowIssueArticleStats && $nrTocItem.views !== null))}
			{assign var=nrShowTocFooter value=true}
		{/if}

		{if $nrShowTocFooter}
			<div class="nr_toc_footer">
				<div class="nr_toc_actions">
					{if !$hideGalleys}
						{if $nrTocItem && $nrTocItem.galleys && $nrTocItem.galleys|@count}
							<ul class="galleys_links">
								{foreach from=$nrTocItem.galleys item=nrGalleyItem}
									<li>
										{assign var="hasArticleAccess" value=$hasAccess}
										{if $currentContext->getSetting('publishingMode') == \APP\journal\Journal::PUBLISHING_MODE_OPEN || $publication->getData('accessStatus') == \APP\submission\Submission::ARTICLE_ACCESS_OPEN}
											{assign var="hasArticleAccess" value=1}
										{/if}
										{assign var="galley" value=$nrGalleyItem.galley}
										{assign var="id" value="article-{$article->getId()}-galley-{$nrGalleyItem.id}"}
										<span class="nr_galley_wrap{if !$nrGalleyItem.isPdf} is-alt-galley{/if}" data-galley-icon="{$nrGalleyItem.icon|escape}">
											{include file="frontend/objects/galley_link.tpl" parent=$article publication=$publication id=$id labelledBy="{$id} article-{$article->getId()}" hasAccess=$hasArticleAccess purchaseFee=$currentJournal->getData('purchaseArticleFee') purchaseCurrency=$currentJournal->getData('currency')}
										</span>
									</li>
								{/foreach}
							</ul>
						{else}
							<ul class="galleys_links">
								{foreach from=$publication->getData('galleys') item=galley}
									{if $primaryGenreIds}
										{assign var="file" value=$galley->getFile()}
										{if !$galley->getData('urlRemote') && !($file && in_array($file->getGenreId(), $primaryGenreIds))}
											{continue}
										{/if}
									{/if}
									<li>
										{assign var="hasArticleAccess" value=$hasAccess}
										{if $currentContext->getSetting('publishingMode') == \APP\journal\Journal::PUBLISHING_MODE_OPEN || $publication->getData('accessStatus') == \APP\submission\Submission::ARTICLE_ACCESS_OPEN}
											{assign var="hasArticleAccess" value=1}
										{/if}
										{assign var="id" value="article-{$article->getId()}-galley-{$galley->getId()}"}
										{include file="frontend/objects/galley_link.tpl" parent=$article publication=$publication id=$id labelledBy="{$id} article-{$article->getId()}" hasAccess=$hasArticleAccess purchaseFee=$currentJournal->getData('purchaseArticleFee') purchaseCurrency=$currentJournal->getData('currency')}
									</li>
								{/foreach}
							</ul>
						{/if}
					{/if}
					{if $nrTocItem && $nrTocItem.doi && $nrTocItem.doiUrl}
						<a class="nr_card_doi nr_toc_doi" href="{$nrTocItem.doiUrl|escape}" rel="noopener"><span class="nr_doi_icon" aria-hidden="true">doi</span>{$nrTocItem.doi|escape}</a>
					{/if}
				</div>

				{if $nrTocItem && $nrShowIssueArticleStats && $nrTocItem.views !== null}
					<div class="nr_toc_stats" aria-label="{translate|escape key="plugins.themes.nusantaraReborn.article.views"} &amp; {translate|escape key="plugins.themes.nusantaraReborn.article.downloads"}">
						<span class="nr_stat_pill" title="{translate|escape key="plugins.themes.nusantaraReborn.article.views"}"><span class="fa fa-eye" aria-hidden="true"></span><span>{translate key="plugins.themes.nusantaraReborn.article.views"}: <strong>{$nrTocItem.views|escape}</strong></span></span>
						<span class="nr_stat_pill" title="{translate|escape key="plugins.themes.nusantaraReborn.article.downloads"}"><span class="fa fa-download" aria-hidden="true"></span><span>{translate key="plugins.themes.nusantaraReborn.article.downloads"}: <strong>{$nrTocItem.downloads|escape}</strong></span></span>
					</div>
				{/if}
			</div>
		{/if}

		{call_hook name="Templates::Issue::Issue::Article"}
	</div>
</div>
