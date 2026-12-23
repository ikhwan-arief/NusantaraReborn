{**
 * NusantaraReborn theme for OJS 3.3 — article landing page. Every core hook, inline PDF.js viewer (when a PDF galley exists),
 * the Citation Style Language markup directly below the primary action box and the bibliographic data remain OJS-rendered.
 * Includes the 3.3.0-24 copyright-statement escaping.
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Derived from templates/frontend/objects/article_details.tpl:
 * Copyright (c) 2014-2021 Simon Fraser University. Copyright (c) 2003-2021 John Willinsky.
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE-GPL-3.0.txt.
 *}
<article class="obj_article_details nr_article">
	{if $publication->getData('status') !== $smarty.const.STATUS_PUBLISHED}
		<div class="cmp_notification notice">
			{capture assign="submissionUrl"}{url page="workflow" op="access" path=$article->getId()}{/capture}
			{translate key="submission.viewingPreview" url=$submissionUrl}
		</div>
	{elseif $currentPublication->getId() !== $publication->getId()}
		<div class="cmp_notification notice">
			{capture assign="latestVersionUrl"}{url page="article" op="view" path=$article->getBestId()}{/capture}
			{translate key="submission.outdatedVersion" datePublished=$publication->getData('datePublished')|date_format:$dateFormatShort urlRecentVersion=$latestVersionUrl|escape}
		</div>
	{/if}

	<div class="nr_article_grid">
		<div class="nr_article_main">
			{if $section}<span class="nr_badge">{$section->getLocalizedTitle()|escape}</span>{/if}
			<h1 class="page_title">{$publication->getLocalizedTitle()|escape}</h1>
			{if $publication->getLocalizedData('subtitle')}<h2 class="subtitle">{$publication->getLocalizedData('subtitle')|escape}</h2>{/if}

			{if $nrAuthors}
				<section class="item authors">
					<h2 class="pkp_screen_reader">{translate key="article.authors"}</h2>
					<ul class="authors nr_authors">
						{foreach from=$nrAuthors item=nrAuthor name=nrAuthors}
							<li><span class="name">{$nrAuthor.name|escape}</span>{if $nrAuthor.affText}<sup>{$nrAuthor.affText|escape}</sup>{/if}{if $nrAuthor.userGroup}<span class="nr_user_group">({$nrAuthor.userGroup|escape})</span>{/if}{if $nrAuthor.orcid}<a class="nr_orcid" href="{$nrAuthor.orcid|escape}" target="_blank" rel="noopener" title="ORCID {$nrAuthor.orcid|escape}"><span aria-hidden="true">iD</span><span class="pkp_screen_reader">ORCID {$nrAuthor.orcid|escape}</span></a>{/if}{if $nrAuthor.isPrimary && $nrCorresponding.email}<a class="nr_mail" href="mailto:{$nrCorresponding.email|escape}" title="{translate|escape key="plugins.themes.nusantaraReborn.article.correspondingAuthor"}"><span class="fa fa-envelope-o" aria-hidden="true"></span><span class="pkp_screen_reader">{translate key="plugins.themes.nusantaraReborn.article.correspondingAuthor"}</span></a>{/if}{if !$smarty.foreach.nrAuthors.last}<span class="nr_sep">,</span>{/if}</li>
						{/foreach}
					</ul>
					{if $nrAffiliations}
						<ol class="nr_affiliations">
							{foreach from=$nrAffiliations item=nrAff}
								<li>{if $nrAffiliations|@count > 1}<span class="nr_aff_num">{$nrAff.index}</span>{/if}<span>{$nrAff.name|escape}</span>{if $nrAff.flag} <span class="nr_flag" role="img" aria-label="{$nrAff.country|escape}" title="{$nrAff.country|escape}">{$nrAff.flag}</span>{/if}</li>
							{/foreach}
						</ol>
					{/if}
				</section>
			{/if}

			{if $nrDates}
				<dl class="nr_dates">
					{if $nrDates.received}<div><dt>{translate key="plugins.themes.nusantaraReborn.article.received"}</dt><dd><time datetime="{$nrDates.received|date_format:"%Y-%m-%d"}">{$nrDates.received|date_format:$dateFormatLong}</time></dd></div>{/if}
					{if $nrDates.revised}<div><dt>{translate key="plugins.themes.nusantaraReborn.article.revised"}</dt><dd><time datetime="{$nrDates.revised|date_format:"%Y-%m-%d"}">{$nrDates.revised|date_format:$dateFormatLong}</time></dd></div>{/if}
					{if $nrDates.accepted}<div><dt>{translate key="plugins.themes.nusantaraReborn.article.accepted"}</dt><dd><time datetime="{$nrDates.accepted|date_format:"%Y-%m-%d"}">{$nrDates.accepted|date_format:$dateFormatLong}</time></dd></div>{/if}
					{if $nrDates.published}<div><dt>{translate key="submissions.published"}</dt><dd><time datetime="{$nrDates.published|date_format:"%Y-%m-%d"}">{$nrDates.published|date_format:$dateFormatLong}</time></dd></div>{/if}
				</dl>
			{/if}

			{if $nrDoiUrl}
				<div class="item doi nr_doi_line"><span class="nr_doi_icon" aria-hidden="true">doi</span><a href="{$nrDoiUrl|escape}">{$nrDoiUrl|escape}</a></div>
			{/if}

			{* 1. ABSTRACT (+ Keywords inside/under Abstract before Full-Text PDF) *}
			{if $publication->getLocalizedData('abstract')}
				<section class="item abstract nr_box">
					<h2 class="label nr_title">{translate key="article.abstract"}</h2>
					<div class="value">{$publication->getLocalizedData('abstract')|strip_unsafe_html}</div>
				</section>
			{/if}

			{if !empty($publication->getLocalizedData('keywords'))}
				<section class="item keywords">
					<h2 class="label nr_title">{translate key="plugins.themes.nusantaraReborn.article.keywords"}</h2>
					<p class="value">{foreach name="keywords" from=$publication->getLocalizedData('keywords') item="keyword"}{$keyword|escape}{if !$smarty.foreach.keywords.last}; {/if}{/foreach}</p>
				</section>
			{/if}

			{* 2. INLINE PDF GALLEY VIEWER (OJS PDF.js viewer) *}
			{if $nrPdfEmbedUrl}
				<section class="item nr_inline_pdf" id="nrInlinePdf">
					<div class="nr_section_head nr_inline_pdf_head">
						<h2 class="label nr_title">{$nrPdfGalley->getGalleyLabel()|escape}</h2>
						<div class="nr_inline_pdf_tools">
							{if $nrPdfViewUrl}
								<a class="nr_btn nr_btn_outline nr_btn_small" href="{$nrPdfViewUrl|escape}" target="_blank" rel="noopener">
									<span class="fa fa-arrows-alt" aria-hidden="true"></span>
									<span>{translate key="plugins.themes.nusantaraReborn.article.fullScreen"}</span>
								</a>
							{/if}
							{if $nrPdfDownloadUrl}
								<a class="nr_btn nr_btn_primary nr_btn_small" href="{$nrPdfDownloadUrl|escape}">
									<span class="fa fa-download" aria-hidden="true"></span>
									<span>{translate key="plugins.themes.nusantaraReborn.article.downloadPdf"}</span>
								</a>
							{/if}
						</div>
					</div>
					<div class="nr_inline_pdf_frame">
						<iframe src="{$nrPdfEmbedUrl|escape}" title="{$nrPdfGalley->getGalleyLabel()|escape}: {$publication->getLocalizedTitle()|strip_tags|escape}" loading="lazy" allow="fullscreen" webkitallowfullscreen="webkitallowfullscreen"></iframe>
					</div>
				</section>
			{/if}

			{* 3. REFERENCES *}
			{if $parsedCitations || $publication->getData('citationsRaw')}
				<section class="item references nr_references" id="nrReferences">
					<div class="nr_section_head">
						<h2 class="label nr_title">{translate key="plugins.themes.nusantaraReborn.article.referencesPreview"}</h2>
						<button type="button" class="nr_link_button" data-nr-references-toggle aria-controls="nrReferenceList" aria-expanded="false">{translate key="plugins.themes.nusantaraReborn.article.viewAllReferences"} <span class="fa fa-arrow-right" aria-hidden="true"></span></button>
					</div>
					<div class="value">
						{if $parsedCitations}
							<ol id="nrReferenceList" class="nr_reference_list is-collapsed">
								{foreach from=$parsedCitations item="parsedCitation"}
									<li>{$parsedCitation->getCitationWithLinks()|strip_unsafe_html} {call_hook name="Templates::Article::Details::Reference" citation=$parsedCitation}</li>
								{/foreach}
							</ol>
						{else}
							<div id="nrReferenceList" class="nr_raw_references">{$publication->getData('citationsRaw')|escape|nl2br}</div>
						{/if}
					</div>
					<button type="button" class="nr_link_button nr_references_more" data-nr-references-toggle aria-controls="nrReferenceList" aria-expanded="false">{translate key="plugins.themes.nusantaraReborn.article.viewAllReferences"} <span class="fa fa-arrow-right" aria-hidden="true"></span></button>
				</section>
			{/if}

			{* 4. USAGE STATISTICS GRAPH & OTHER PLUGINS (via Templates::Article::Main in OJS 3.3) *}
			{call_hook name="Templates::Article::Main"}

			{assign var="hasBiographies" value=0}
			{foreach from=$publication->getData('authors') item=author}
				{if $author->getLocalizedData('biography')}{assign var="hasBiographies" value=$hasBiographies+1}{/if}
			{/foreach}
			{if $hasBiographies}
				<section class="item author_bios">
					<h2 class="label nr_title">{if $hasBiographies > 1}{translate key="submission.authorBiographies"}{else}{translate key="submission.authorBiography"}{/if}</h2>
					{foreach from=$publication->getData('authors') item=author}
						{if $author->getLocalizedData('biography')}
							<section class="sub_item">
								<h3 class="label">{$author->getFullName()|escape}</h3>
								<div class="value">{$author->getLocalizedData('biography')|strip_unsafe_html}</div>
							</section>
						{/if}
					{/foreach}
				</section>
			{/if}
		</div>

		<aside class="entry_details nr_article_side">
			{* TOP RIGHT BOX: Download PDF, View Online, Additional Galleys, Copy Link / Citation & Share *}
			<div class="nr_box nr_side_actions">
				{if $nrGalley}
					<a class="nr_btn nr_btn_primary nr_download" href="{$nrGalleyDownloadUrl|escape}">
						<span class="fa {if $nrGalley->isPdfGalley()}fa-file-pdf-o{else}fa-file-text-o{/if}" aria-hidden="true"></span>
						<span>{if $nrGalley->isPdfGalley()}{translate key="plugins.themes.nusantaraReborn.article.downloadPdf"}{else}{$nrGalley->getGalleyLabel()|escape}{/if}{if $nrGalleySize} <small>({$nrGalleySize|escape})</small>{/if}</span>
						<span class="fa fa-download" aria-hidden="true"></span>
					</a>
					{if $nrGalleyViewUrl}
						<a class="nr_btn nr_btn_dark nr_view_online" href="{$nrGalleyViewUrl|escape}">
							<span class="fa fa-eye" aria-hidden="true"></span>
							<span>{translate key="plugins.themes.nusantaraReborn.article.readOnline"}</span>
						</a>
					{/if}
				{else}
					<div class="nr_no_galley_notice">
						<span class="fa fa-file-pdf-o" aria-hidden="true"></span>
						<span>{translate key="plugins.themes.nusantaraReborn.article.pdfNotAvailable"}</span>
					</div>
				{/if}

				{if $primaryGalleys|@count > 1}
					<ul class="value galleys_links nr_more_galleys">
						{foreach from=$primaryGalleys item=galley}
							{if !$nrGalley || $galley->getId() != $nrGalley->getId()}
								<li>{include file="frontend/objects/galley_link.tpl" parent=$article publication=$publication galley=$galley purchaseFee=$currentJournal->getData('purchaseArticleFee') purchaseCurrency=$currentJournal->getData('currency')}</li>
							{/if}
						{/foreach}
					</ul>
				{/if}

				{capture assign="nrArticleUrl"}{url page="article" op="view" path=$article->getBestId()}{/capture}
				{capture assign="nrShareTitle"}{$publication->getLocalizedTitle()|strip_tags}{/capture}
				<div class="nr_side_buttons">
					{if $citation && $citationDownloads|@count}
						<details class="nr_dropdown">
							<summary class="nr_btn nr_btn_outline"><span class="fa fa-quote-left" aria-hidden="true"></span><span>{translate key="submission.howToCite.downloadCitation"}</span><span class="fa fa-angle-down" aria-hidden="true"></span></summary>
							<ul>
								{foreach from=$citationDownloads item="citationDownload"}
									<li><a href="{url page="citationstylelanguage" op="download" path=$citationDownload.id params=$citationArgs}"><span class="fa fa-download" aria-hidden="true"></span>{$citationDownload.title|escape}</a></li>
								{/foreach}
							</ul>
						</details>
					{else}
						<button type="button" class="nr_btn nr_btn_outline" data-nr-copy="{$nrArticleUrl|escape}">
							<span class="fa fa-link" aria-hidden="true"></span>
							<span>{translate key="plugins.themes.nusantaraReborn.article.copyLink"}</span>
						</button>
					{/if}
					<details class="nr_dropdown nr_share">
						<summary class="nr_btn nr_btn_outline"><span class="fa fa-share-alt" aria-hidden="true"></span><span>{translate key="plugins.themes.nusantaraReborn.article.share"}</span><span class="fa fa-angle-down" aria-hidden="true"></span></summary>
						<ul>
							<li><button type="button" data-nr-copy="{$nrArticleUrl|escape}"><span class="fa fa-link" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.copyLink"}</button></li>
							<li><a href="https://api.whatsapp.com/send?text={$nrShareTitle|escape:"url"}%20{$nrArticleUrl|escape:"url"}" target="_blank" rel="noopener"><span class="fa fa-whatsapp" aria-hidden="true"></span>WhatsApp</a></li>
							<li><a href="https://www.linkedin.com/sharing/share-offsite/?url={$nrArticleUrl|escape:"url"}" target="_blank" rel="noopener"><span class="fa fa-linkedin" aria-hidden="true"></span>LinkedIn</a></li>
							<li><a href="https://twitter.com/intent/tweet?url={$nrArticleUrl|escape:"url"}&amp;text={$nrShareTitle|escape:"url"}" target="_blank" rel="noopener"><span class="fa fa-twitter" aria-hidden="true"></span>X</a></li>
							<li><a href="https://www.facebook.com/sharer/sharer.php?u={$nrArticleUrl|escape:"url"}" target="_blank" rel="noopener"><span class="fa fa-facebook" aria-hidden="true"></span>Facebook</a></li>
							<li><a href="mailto:?subject={$nrShareTitle|escape:"url"}&amp;body={$nrArticleUrl|escape:"url"}"><span class="fa fa-envelope" aria-hidden="true"></span>{translate key="user.email"}</a></li>
						</ul>
					</details>
				</div>
			</div>

			{* SECOND RIGHT BOX: How to Cite (CSL in OJS 3.3) & Templates::Article::Details blocks *}
			{if $citation}
				<section class="nr_box item citation">
					<h2 class="nr_title">{translate key="submission.howToCite"}</h2>
					<div class="sub_item citation_display">
						<div id="citationOutput" role="region" aria-live="polite">{$citation}</div>
						<div class="citation_formats">
							<button class="cmp_button citation_formats_button" aria-controls="cslCitationFormats" aria-expanded="false" data-csl-dropdown="true">{translate key="submission.howToCite.citationFormats"}</button>
							<div id="cslCitationFormats" class="citation_formats_list" aria-hidden="true">
								<ul class="citation_formats_styles">
									{foreach from=$citationStyles item="citationStyle"}
										<li><a aria-controls="citationOutput" href="{url page="citationstylelanguage" op="get" path=$citationStyle.id params=$citationArgs}" data-load-citation data-json-href="{url page="citationstylelanguage" op="get" path=$citationStyle.id params=$citationArgsJson}">{$citationStyle.title|escape}</a></li>
									{/foreach}
								</ul>
							</div>
						</div>
					</div>
					<button type="button" class="nr_btn nr_btn_outline nr_btn_small" data-nr-copy-target="citationOutput"><span class="fa fa-clone" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.copyCitation"}</button>
				</section>
			{/if}

			{call_hook name="Templates::Article::Details"}

			<section class="nr_box nr_article_info">
				<h2 class="nr_title">{translate key="plugins.themes.nusantaraReborn.article.information"}</h2>
				<dl class="nr_fact_list">
					{if $section}<div><dt><span class="fa fa-book" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.type"}</dt><dd>{$section->getLocalizedTitle()|escape}</dd></div>{/if}
					{if $issue}<div><dt><span class="fa fa-database" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.volumeIssuePages"}</dt><dd><a href="{url page="issue" op="view" path=$issue->getBestIssueId()}">{$issue->getIssueIdentification()|strip_tags|escape}</a>{if $publication->getData('pages')}, {translate key="plugins.themes.nusantaraReborn.article.pagesShort" pages=$publication->getData('pages')|escape}{/if}</dd></div>{/if}
					{if $publication->getData('datePublished')}
						<div><dt><span class="fa fa-calendar" aria-hidden="true"></span>{translate key="submissions.published"}</dt><dd>
							{if $firstPublication->getID() === $publication->getId()}{$firstPublication->getData('datePublished')|date_format:$dateFormatLong}{else}{translate key="submission.updatedOn" datePublished=$firstPublication->getData('datePublished')|date_format:$dateFormatShort dateUpdated=$publication->getData('datePublished')|date_format:$dateFormatShort}{/if}
						</dd></div>
					{/if}
					{if $nrDoi}<div><dt><span class="nr_doi_icon" aria-hidden="true">doi</span>DOI</dt><dd><a href="{$nrDoiUrl|escape}">{$nrDoi|escape}</a></dd></div>{/if}
					<div><dt><span class="fa fa-eye" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.views"}</dt><dd>{$nrViews|escape}</dd></div>
					<div><dt><span class="fa fa-download" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.article.downloads"}</dt><dd>{$nrDownloads|escape}</dd></div>
					{foreach from=$pubIdPlugins item=pubIdPlugin}
						{if $pubIdPlugin->getPubIdType() == 'doi'}{continue}{/if}
						{assign var=pubId value=$article->getStoredPubId($pubIdPlugin->getPubIdType())}
						{if $pubId}<div class="pubid"><dt><span class="fa fa-link" aria-hidden="true"></span>{$pubIdPlugin->getPubIdDisplayType()|escape}</dt><dd>{if $pubIdPlugin->getResolvingURL($currentJournal->getId(), $pubId)|escape}<a id="pub-id::{$pubIdPlugin->getPubIdType()|escape}" href="{$pubIdPlugin->getResolvingURL($currentJournal->getId(), $pubId)|escape}">{$pubId|escape}</a>{else}{$pubId|escape}{/if}</dd></div>{/if}
					{/foreach}
					{if $categories}<div><dt><span class="fa fa-tags" aria-hidden="true"></span>{translate key="category.category"}</dt><dd>{foreach from=$categories item=category name=nrCats}<a href="{url router=$smarty.const.ROUTE_PAGE page="catalog" op="category" path=$category->getPath()|escape}">{$category->getLocalizedTitle()|escape}</a>{if !$smarty.foreach.nrCats.last}, {/if}{/foreach}</dd></div>{/if}
				</dl>
				{if $supplementaryGalleys}
					<h3 class="label">{translate key="submission.additionalFiles"}</h3>
					<ul class="supplementary_galleys_links">
						{foreach from=$supplementaryGalleys item=galley}
							<li>{include file="frontend/objects/galley_link.tpl" parent=$article publication=$publication galley=$galley isSupplementary="1"}</li>
						{/foreach}
					</ul>
				{/if}
				{if count($article->getPublishedPublications()) > 1}
					<h3 class="label">{translate key="submission.versions"}</h3>
					<ul class="versions">
						{foreach from=array_reverse($article->getPublishedPublications()) item=iPublication}
							{capture assign="name"}{translate key="submission.versionIdentity" datePublished=$iPublication->getData('datePublished')|date_format:$dateFormatShort version=$iPublication->getData('version')}{/capture}
							<li>{if $iPublication->getId() === $publication->getId()}{$name}{elseif $iPublication->getId() === $currentPublication->getId()}<a href="{url page="article" op="view" path=$article->getBestId()}">{$name}</a>{else}<a href="{url page="article" op="view" path=$article->getBestId()|to_array:"version":$iPublication->getId()}">{$name}</a>{/if}</li>
						{/foreach}
					</ul>
				{/if}
			</section>

			{if $nrCorresponding}
				<section class="nr_box nr_corresponding">
					<h2 class="nr_title">{translate key="plugins.themes.nusantaraReborn.article.correspondingAuthor"}</h2>
					<div class="nr_corresponding_body">
						<span class="fa fa-envelope-o" aria-hidden="true"></span>
						<div>
							<strong>{$nrCorresponding.name|escape}</strong>
							{if $nrCorresponding.affiliation}<div class="nr_address">{$nrCorresponding.affiliation|escape}</div>{/if}
							{if $nrCorresponding.email}<div>{translate key="user.email"}: <a href="mailto:{$nrCorresponding.email|escape}">{$nrCorresponding.email|escape}</a></div>{/if}
						</div>
					</div>
				</section>
			{/if}

			{if $currentContext->getLocalizedData('licenseTerms') || $publication->getData('licenseUrl')}
				<section class="nr_box item copyright nr_license">
					<h2 class="nr_title">{translate key="submission.license"}</h2>
					<div class="nr_license_body">
						{if $currentContext->getData('publishingMode') == $smarty.const.PUBLISHING_MODE_OPEN}<span class="nr_oa_icon nr_oa_large" aria-hidden="true"></span>{/if}
						<div>
							{if $nrLicenseName}<p>{translate key="plugins.themes.nusantaraReborn.article.licenseText" license=$nrLicenseName}</p>{/if}
							{if $publication->getLocalizedData('copyrightHolder')}<p>{translate|escape key="submission.copyrightStatement" copyrightHolder=$publication->getLocalizedData('copyrightHolder') copyrightYear=$publication->getData('copyrightYear')}</p>{/if}
						</div>
					</div>
					{if $publication->getData('licenseUrl')}
						<div class="nr_license_links">
							{if $ccLicenseBadge}{$ccLicenseBadge}{/if}
							<a href="{$publication->getData('licenseUrl')|escape}" rel="license">{translate key="plugins.themes.nusantaraReborn.article.viewLicense"} <span class="fa fa-arrow-right" aria-hidden="true"></span></a>
						</div>
					{/if}
					{$nrLicenseTerms}
				</section>
			{/if}
		</aside>
	</div>

	{if $nrRelated}
		<section class="nr_related">
			<div class="nr_section_head">
				<h2 class="nr_title">{translate key="plugins.themes.nusantaraReborn.article.related"}</h2>
				<a href="{url page="issue" op="archive"}">{translate key="plugins.themes.nusantaraReborn.article.moreArticles"} <span class="fa fa-arrow-right" aria-hidden="true"></span></a>
			</div>
			<ul class="nr_cards">
				{foreach from=$nrRelated item=nrItem}
					{include file="frontend/objects/nr_article_card.tpl" nrItem=$nrItem nrCardIssue=null nrCardFull=false}
				{/foreach}
			</ul>
		</section>
	{/if}
</article>
