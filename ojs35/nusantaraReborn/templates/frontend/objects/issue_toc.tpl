{**
 * NusantaraReborn theme for OJS 3.5 — issue table of contents (2-column layout: article list on the left,
 * issue cover + issue statistics + author country choropleth map & flag breakdown on the right).
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Derived from templates/frontend/objects/issue_toc.tpl:
 * Copyright (c) 2014-2021 Simon Fraser University. Copyright (c) 2003-2021 John Willinsky.
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE-GPL-3.0.txt.
 *}
{if !$heading}
	{assign var="heading" value="h2"}
{/if}
{assign var="articleHeading" value="h3"}
{if $heading == "h3"}
	{assign var="articleHeading" value="h4"}
{elseif $heading == "h4"}
	{assign var="articleHeading" value="h5"}
{elseif $heading == "h5"}
	{assign var="articleHeading" value="h6"}
{/if}
<div class="obj_issue_toc nr_issue_toc">

	{if !$issue->getPublished()}
		{include file="frontend/components/notification.tpl" type="warning" messageKey="editor.issues.preview"}
	{/if}

	{assign var=issueCover value=$issue->getLocalizedCoverImageUrl()}
	{assign var=doiObject value=$issue->getData('doiObject')}

	<div class="nr_issue_layout">
		{* LEFT COLUMN: Issue description (if any) + Article sections & cards *}
		<div class="nr_issue_main">
			{if $issue->hasDescription()}
				<div class="description nr_box nr_issue_description">
					{$issue->getLocalizedDescription()|strip_unsafe_html}
				</div>
			{/if}

			{if $nrIssueHasCorresponding}
				<p class="nr_corr_legend">
					<span class="nr_corr_badge" aria-hidden="true">*</span>
					<span>{translate key="plugins.themes.nusantaraReborn.issue.correspondingLegend"}</span>
				</p>
			{/if}

			<div class="sections nr_issue_sections">
				{foreach name=sections from=$publishedSubmissions item=section}
					{if $section.articles}
						<section class="section nr_issue_section">
							{if $section.title}
								<{$heading} class="nr_title">
									{$section.title|escape}
								</{$heading}>
							{/if}
							<ul class="cmp_article_list articles nr_toc_list">
								{foreach from=$section.articles item=article}
									<li>
										{include file="frontend/objects/article_summary.tpl" heading=$articleHeading nrInIssueToc=true}
									</li>
								{/foreach}
							</ul>
						</section>
					{/if}
				{/foreach}
			</div>
		</div>

		{* RIGHT COLUMN: Cover box, Issue Statistics box, and Author Countries Map box *}
		<aside class="nr_issue_side" aria-label="{$issue->getIssueIdentification()|strip_tags|escape}">
			{* BOX 1: Issue Cover, Published Date, Identifiers & Full-Issue Galleys *}
			<section class="heading nr_box nr_issue_cover_box">
				<div class="cover nr_issue_side_cover">
					{capture assign="defaultAltText"}
						{translate key="issue.viewIssueIdentification" identification=$issue->getIssueIdentification()|escape}
					{/capture}
					<img src="{if $issueCover}{$issueCover|escape}{else}{$nrDefaultCoverUrl|escape}{/if}" alt="{if $issueCover}{$issue->getLocalizedCoverImageAltText()|escape|default:$defaultAltText}{else}{$defaultAltText|escape}{/if}" decoding="async">
				</div>

				<div class="nr_issue_side_meta">
					{if $includeIssuePublishDate && $issue->getDatePublished()}
						<div class="published nr_issue_published">
							<span class="fa fa-calendar" aria-hidden="true"></span>
							<span class="label">{translate key="submissions.published"}:</span>
							<span class="value"><time datetime="{$issue->getDatePublished()|date_format:"Y-m-d"}">{$issue->getDatePublished()|date_format:$dateFormatLong}</time></span>
						</div>
					{/if}

					{foreach from=$pubIdPlugins item=pubIdPlugin}
						{assign var=pubId value=$issue->getStoredPubId($pubIdPlugin->getPubIdType())}
						{if $pubId}
							{assign var="resolvingUrl" value=$pubIdPlugin->getResolvingURL($currentJournal->getId(), $pubId)|escape}
							<div class="pub_id {$pubIdPlugin->getPubIdType()|escape}">
								<span class="type">{$pubIdPlugin->getPubIdDisplayType()|escape}:</span>
								<span class="id">
									{if $resolvingUrl}
										<a href="{$resolvingUrl|escape}">{$resolvingUrl}</a>
									{else}
										{$pubId|escape}
									{/if}
								</span>
							</div>
						{/if}
					{/foreach}

					{if $doiObject}
						{assign var="doiUrl" value=$doiObject->getData('resolvingUrl')|escape}
						<div class="pub_id doi nr_doi_line">
							<span class="nr_doi_icon" aria-hidden="true">doi</span>
							<span class="id"><a href="{$doiUrl|escape}">{$doiUrl}</a></span>
						</div>
					{/if}

					{if $issueGalleys}
						<div class="galleys nr_issue_galleys">
							<div id="issueTocGalleyLabel" class="nr_issue_galleys_label">{translate key="issue.fullIssue"}</div>
							<ul class="galleys_links">
								{foreach from=$issueGalleys item=galley}
									<li>
										{include file="frontend/objects/galley_link.tpl" parent=$issue labelledBy="issueTocGalleyLabel" purchaseFee=$currentJournal->getData('purchaseIssueFee') purchaseCurrency=$currentJournal->getData('currency')}
									</li>
								{/foreach}
							</ul>
						</div>
					{/if}
				</div>
			</section>

			{* BOX 2: Issue Statistics *}
			{if $nrShowIssueSidebarStatsMap && $nrIssueSummary && $nrIssueSummary.articles}
				<section class="nr_box nr_issue_stats_box">
					<h2 class="nr_title">{translate key="plugins.themes.nusantaraReborn.issue.statistics"}</h2>
					<dl class="nr_issue_stat_grid">
						<div class="nr_issue_stat_cell">
							<dt><span class="fa fa-file-text-o" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.issue.articlesPublished"}</dt>
							<dd>{$nrIssueSummary.articles|escape}</dd>
						</div>
						<div class="nr_issue_stat_cell">
							<dt><span class="fa fa-users" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.issue.totalAuthors"}</dt>
							<dd>{$nrIssueSummary.authors|escape}</dd>
						</div>
						{if $nrIssueSummary.views !== null}
							<div class="nr_issue_stat_cell">
								<dt><span class="fa fa-eye" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.issue.totalViews"}</dt>
								<dd>{$nrIssueSummary.views|escape}</dd>
							</div>
							<div class="nr_issue_stat_cell">
								<dt><span class="fa fa-download" aria-hidden="true"></span>{translate key="plugins.themes.nusantaraReborn.issue.totalDownloads"}</dt>
								<dd>{$nrIssueSummary.downloads|escape}</dd>
							</div>
						{/if}
					</dl>
				</section>
			{/if}

			{* BOX 3: Author Countries Map + Flag Breakdown *}
			{if $nrShowIssueSidebarStatsMap && $nrIssueCountries && $nrIssueCountries|@count}
				<section class="nr_box nr_issue_map_box">
					<div class="nr_section_head nr_map_head">
						<h2 class="nr_title">{translate key="plugins.themes.nusantaraReborn.issue.authorCountries"}</h2>
						<span class="nr_country_total_badge">{$nrIssueSummary.countries|escape}</span>
					</div>
					{if $nrIssueWorldMapSvg}
						<div class="nr_world_map_wrap">
							{$nrIssueWorldMapSvg}
						</div>
					{/if}
					<ul class="nr_country_stats_list">
						{foreach from=$nrIssueCountries item=nrCountry}
							<li>
								<span class="nr_country_label">
									{if $nrCountry.flag}<span class="nr_flag" role="img" aria-label="{$nrCountry.name|escape}">{$nrCountry.flag}</span>{/if}
									<span class="nr_country_name">{$nrCountry.name|escape}</span>
								</span>
								<span class="nr_country_metrics">
									<strong>{if $nrCountry.authors == 1}{translate key="plugins.themes.nusantaraReborn.issue.oneAuthor"}{else}{translate key="plugins.themes.nusantaraReborn.issue.manyAuthors" num=$nrCountry.authors}{/if}</strong>
									<span class="nr_country_articles">({if $nrCountry.articles == 1}{translate key="plugins.themes.nusantaraReborn.archive.oneArticle"}{else}{translate key="plugins.themes.nusantaraReborn.archive.manyArticles" num=$nrCountry.articles}{/if})</span>
								</span>
							</li>
						{/foreach}
					</ul>
				</section>
			{/if}

			{* BOX 4: Sidebar & Custom Blocks (placed below Author Countries on Issue page) *}
			{if !empty($nrIssueSidebarCode) && $nrIssueSidebarCode|trim !== ''}
				<div class="pkp_structure_sidebar nr_issue_custom_blocks" role="complementary" aria-label="{translate|escape key="common.navigation.sidebar"}">
					{$nrIssueSidebarCode}
				</div>
			{/if}
		</aside>
	</div>
</div>
