{**
 * NusantaraReborn theme for OJS 3.5 — editorial masthead page.
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Derived from lib/pkp/templates/frontend/pages/editorialMasthead.tpl:
 * Copyright (c) 2024 Simon Fraser University. Copyright (c) 2024 John Willinsky.
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE-GPL-3.0.txt.
 *
 * Displays active masthead members with optional external profile badge (e.g. Scopus) and
 * verified ORCID side-by-side, plus country flags from each member's OJS user profile.
 * Optionally links to Editorial History according to the theme setting.
 *}
{include file="frontend/components/header.tpl" pageTitle="common.editorialMasthead"}

<div class="page page_masthead">
	{include file="frontend/components/breadcrumbs.tpl" currentTitleKey="common.editorialMasthead"}

	<h1>{translate key="common.editorialMasthead"}</h1>
	{foreach from=$mastheadRoles item="mastheadRole"}
		{if array_key_exists($mastheadRole->id, $mastheadUsers)}
			<h2>{$mastheadRole->getLocalizedData('name')|escape}</h2>
			<ul class="user_listing" role="list">
			{foreach from=$mastheadUsers[$mastheadRole->id] item="mastheadUser"}
				{assign var="nrUserId" value=$mastheadUser['user']->getId()}
				{assign var="nrExtra" value=$nrMastheadExtras[$nrUserId]}
				<li>
					{strip}
						{if !empty($mastheadUser['dateStart'])}
							<span class="date_start">{translate key="common.fromUntil" from=$mastheadUser['dateStart'] until=""}</span>
						{/if}
						<span class="name">
							<span>{$mastheadUser['user']->getFullName()|escape}</span>
							{if $nrExtra && $nrExtra.profileUrl}
								<a class="nr_profile_badge{if $nrExtra.isScopus} nr_scopus_badge{/if}" href="{$nrExtra.profileUrl|escape}" target="_blank" rel="noopener noreferrer" aria-label="{$nrExtra.profileLabel|escape}: {$mastheadUser['user']->getFullName()|escape}">{$nrExtra.profileLabel|escape}</a>
							{/if}
							{if $mastheadUser['user']->getData('orcid') && $mastheadUser['user']->hasVerifiedOrcid()}
								<span class="orcid">
									<a href="{$mastheadUser['user']->getData('orcid')|escape}" target="_blank" rel="noopener noreferrer" aria-label="{translate key="common.editorialHistory.page.orcidLink" name=$mastheadUser['user']->getFullName()|escape}">
										{$orcidIcon}
									</a>
								</span>
							{/if}
						</span>
						{if !empty($mastheadUser['user']->getLocalizedData('affiliation'))}
							<span class="affiliation">{$mastheadUser['user']->getLocalizedData('affiliation')|escape}{if $nrExtra && $nrExtra.flag} <span class="nr_flag" role="img" aria-label="{$nrExtra.country|escape}" title="{$nrExtra.country|escape}">{$nrExtra.flag}</span>{/if}</span>
						{/if}
					{/strip}
				</li>
			{/foreach}
			</ul>
		{/if}
	{/foreach}

	{if $nrShowEditorialHistory|default:true}
		<p>
			{capture assign=editorialHistoryUrl}{url page="about" op="editorialHistory" router=\PKP\core\PKPApplication::ROUTE_PAGE}{/capture}
			{translate key="about.editorialMasthead.linkToEditorialHistory" url=$editorialHistoryUrl}
		</p>
	{/if}

	{if $reviewers && $reviewers->count()}
		<hr>
		<h2>{translate key="common.editorialMasthead.peerReviewers"}</h2>
		<p>{translate key="common.editorialMasthead.peerReviewers.description" year=$previousYear}</p>
		<ul class="user_listing" role="list">
		{foreach from=$reviewers item="reviewer"}
			{assign var="nrRevId" value=$reviewer->getId()}
			{assign var="nrRevExtra" value=$nrMastheadExtras[$nrRevId]}
			<li>
				{strip}
					<span class="name">
						<span>{$reviewer->getFullName()|escape}</span>
						{if $nrRevExtra && $nrRevExtra.profileUrl}
							<a class="nr_profile_badge{if $nrRevExtra.isScopus} nr_scopus_badge{/if}" href="{$nrRevExtra.profileUrl|escape}" target="_blank" rel="noopener noreferrer" aria-label="{$nrRevExtra.profileLabel|escape}: {$reviewer->getFullName()|escape}">{$nrRevExtra.profileLabel|escape}</a>
						{/if}
						{if $reviewer->getData('orcid') && $reviewer->hasVerifiedOrcid()}
							<span class="orcid">
								<a href="{$reviewer->getData('orcid')|escape}" target="_blank" rel="noopener noreferrer" aria-label="{translate key="common.editorialHistory.page.orcidLink" name=$reviewer->getFullName()|escape}">
									{$orcidIcon}
								</a>
							</span>
						{/if}
					</span>
					{if !empty($reviewer->getLocalizedData('affiliation'))}
						<span class="affiliation">{$reviewer->getLocalizedData('affiliation')|escape}{if $nrRevExtra && $nrRevExtra.flag} <span class="nr_flag" role="img" aria-label="{$nrRevExtra.country|escape}" title="{$nrRevExtra.country|escape}">{$nrRevExtra.flag}</span>{/if}</span>
					{/if}
				{/strip}
			</li>
		{/foreach}
		</ul>
	{/if}
</div><!-- .page -->

{include file="frontend/components/footer.tpl"}
