{**
 * NusantaraReborn theme for OJS 3.5 — issue landing page (Current Issue and single Issue view).
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Derived from templates/frontend/pages/issue.tpl:
 * Copyright (c) 2014-2021 Simon Fraser University. Copyright (c) 2003-2021 John Willinsky.
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE-GPL-3.0.txt.
 *}
{include file="frontend/components/header.tpl" pageTitleTranslated=$issueIdentification isFullWidth=true}

<div class="page page_issue nr_issue_page">
	{if !$issue}
		{include file="frontend/components/breadcrumbs_issue.tpl" currentTitleKey="current.noCurrentIssue"}
		<h1 class="page_title nr_title">{translate key="current.noCurrentIssue"}</h1>
		{include file="frontend/components/notification.tpl" type="warning" messageKey="current.noCurrentIssueDesc"}
	{else}
		{capture assign="nrIssueSidebarCode"}{call_hook name="Templates::Common::Sidebar"}{/capture}
		{include file="frontend/components/breadcrumbs_issue.tpl" currentTitle=$issueIdentification}
		<h1 class="page_title nr_title">{$issueIdentification|escape}</h1>
		{include file="frontend/objects/issue_toc.tpl" nrIssueSidebarCode=$nrIssueSidebarCode}
	{/if}
</div>

{include file="frontend/components/footer.tpl" isFullWidth=true nrSkipFooterSidebar=!empty($issue)}
