<?php
/**
 * @file plugins/themes/nusantaraReborn/NusantaraRebornThemePlugin.inc.php
 *
 * Developed by Ikhwan Arief (ikhwan[at]unand.ac.id).
 * Copyright (c) 2026 Ikhwan Arief. Copyright held by the application developer.
 * Code license: GPL-3.0-or-later. See LICENSE and LICENSE-GPL-3.0.txt.
 *
 * NusantaraReborn: a general-purpose scholarly journal theme with an Indonesian visual character,
 * for OJS 3.3. It is a child of the OJS Default Theme, so navigation, forms, accessibility helpers,
 * metadata plugins and template hooks stay with OJS. Journal identity (name, logo, favicon,
 * publisher, policies) always comes from the journal's own OJS configuration.
 */

import('lib.pkp.classes.plugins.ThemePlugin');

class NusantaraRebornThemePlugin extends ThemePlugin
{
    /** Preset used when no or an unknown value is stored. */
    const DEFAULT_PRESET = 'zamrudKhatulistiwa';

    /** System font stacks; used alone in "system" mode and as fallbacks in "google" mode. */
    const SYSTEM_SERIF = 'ui-serif, Georgia, Cambria, "Times New Roman", "Noto Serif", serif';
    const SYSTEM_SANS = 'system-ui, -apple-system, "Segoe UI", Roboto, "Noto Sans", "Helvetica Neue", Arial, sans-serif';

    /**
     * Presets. Colour tokens live in styles/presets.css (generated from scripts/presets.json);
     * this list only holds what PHP needs. scripts/validate.sh checks both stay in sync.
     */
    protected $presets = [
        'zamrudKhatulistiwa' => ['metaColour' => '#0E4030', 'serif' => 'Source Serif 4', 'sans' => 'Source Sans 3', 'hero' => 'zamrud-khatulistiwa'],
        'bahariNusantara' => ['metaColour' => '#103553', 'serif' => 'Noto Serif', 'sans' => 'Noto Sans', 'hero' => 'bahari-nusantara'],
        'batikSogan' => ['metaColour' => '#4E2F1E', 'serif' => 'Source Serif 4', 'sans' => 'Source Sans 3', 'hero' => 'batik-sogan'],
        'merahPutih' => ['metaColour' => '#7A1C26', 'serif' => 'Noto Serif', 'sans' => 'Noto Sans', 'hero' => 'merah-putih'],
        'tenunSenja' => ['metaColour' => '#272C55', 'serif' => 'Source Serif 4', 'sans' => 'Source Sans 3', 'hero' => 'tenun-senja'],
    ];

    /** Google Fonts families per font name, weights limited to what the stylesheet uses. */
    protected $googleFamilies = [
        'Source Serif 4' => 'Source+Serif+4:opsz,wght@8..60,500;8..60,600;8..60,700',
        'Source Sans 3' => 'Source+Sans+3:wght@400;500;600;700',
        'Noto Serif' => 'Noto+Serif:wght@500;600;700',
        'Noto Sans' => 'Noto+Sans:wght@400;500;600;700',
    ];

    /**
     * Initialize theme options, styles and scripts.
     */
    public function init()
    {
        $this->setParent('defaultthemeplugin');

        // Parent options replaced by the NusantaraReborn design system.
        $this->removeOption('baseColour');
        $this->removeOption('typography');
        $this->removeOption('useHomepageImageAsHeader');
        $this->removeOption('showDescriptionInJournalIndex');

        // The parent init() already ran with values saved while the Default Theme was active.
        // Drop the font and header-image styles those hidden options would still inject, so the
        // "system" font mode never loads an external font stylesheet.
        $this->removeStyle('font');
        $this->removeStyle('homepageImage');

        // Read-only guide block at the top of the theme settings (no value is stored).
        $this->addOption('nrSettingsGuide', 'FieldHTML', [
            'label' => __('plugins.themes.nusantaraReborn.option.guide.label'),
            'description' => $this->settingsGuideHtml(),
        ]);

        $presetOptions = [];
        foreach (array_keys($this->presets) as $id) {
            $presetOptions[] = ['value' => $id, 'label' => __('plugins.themes.nusantaraReborn.option.colourScheme.' . $id)];
        }
        $this->addOption('colourScheme', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.colourScheme.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.colourScheme.description'),
            'options' => $presetOptions,
            'default' => self::DEFAULT_PRESET,
        ]);

        $this->addOption('nusantaraOrnaments', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.nusantaraOrnaments.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.nusantaraOrnaments.description'),
            'options' => [
                ['value' => 'subtle', 'label' => __('plugins.themes.nusantaraReborn.option.nusantaraOrnaments.subtle')],
                ['value' => 'off', 'label' => __('plugins.themes.nusantaraReborn.option.nusantaraOrnaments.off')],
            ],
            'default' => 'subtle',
        ]);

        $this->addOption('fontSource', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.fontSource.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.fontSource.description'),
            'options' => [
                ['value' => 'system', 'label' => __('plugins.themes.nusantaraReborn.option.fontSource.system')],
                ['value' => 'google', 'label' => __('plugins.themes.nusantaraReborn.option.fontSource.google')],
            ],
            'default' => 'system',
        ]);

        foreach (['journalTagline', 'heroDescription', 'heroCaption', 'publisherLine'] as $name) {
            $this->addOption($name, 'FieldText', [
                'label' => __('plugins.themes.nusantaraReborn.option.' . $name . '.label'),
                'description' => __('plugins.themes.nusantaraReborn.option.' . $name . '.description'),
                'isMultilingual' => true,
            ]);
        }

        $this->addOption('publisherUrl', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.publisherUrl.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.publisherUrl.description'),
        ]);

        $this->addOption('featureHighlights', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.featureHighlights.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.featureHighlights.description'),
            'isMultilingual' => true,
        ]);

        foreach (['publicationFrequencyLabel', 'peerReviewLabel', 'apcLabel', 'languageLabel', 'indexingLabel', 'archivingLabel', 'subjectAreaLabel'] as $name) {
            $this->addOption($name, 'FieldText', [
                'label' => __('plugins.themes.nusantaraReborn.option.' . $name . '.label'),
                'description' => __('plugins.themes.nusantaraReborn.option.' . $name . '.description'),
                'isMultilingual' => true,
            ]);
        }

        $this->addOption('indexedIn', 'FieldTextarea', [
            'label' => __('plugins.themes.nusantaraReborn.option.indexedIn.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.indexedIn.description'),
        ]);

        $this->addOption('editorInChiefName', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.editorInChiefName.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.editorInChiefName.description'),
        ]);
        $this->addOption('editorInChiefRole', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.editorInChiefRole.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.editorInChiefRole.description'),
            'isMultilingual' => true,
        ]);
        $this->addOption('editorInChiefAffiliation', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.editorInChiefAffiliation.label'),
            'isMultilingual' => true,
        ]);
        $this->addOption('editorInChiefPhoto', 'FieldText', [
            'label' => __('plugins.themes.nusantaraReborn.option.editorInChiefPhoto.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.editorInChiefPhoto.description'),
        ]);
        $this->addOption('editorInChiefBio', 'FieldTextarea', [
            'label' => __('plugins.themes.nusantaraReborn.option.editorInChiefBio.label'),
            'isMultilingual' => true,
        ]);

        $this->addOption('latestArticlesCount', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.latestArticlesCount.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.latestArticlesCount.description'),
            'options' => [
                ['value' => '3', 'label' => __('plugins.themes.nusantaraReborn.option.latestArticlesCount.3')],
                ['value' => '4', 'label' => __('plugins.themes.nusantaraReborn.option.latestArticlesCount.4')],
                ['value' => '5', 'label' => __('plugins.themes.nusantaraReborn.option.latestArticlesCount.5')],
            ],
            'default' => '3',
        ]);

        $this->addOption('showCorrespondingEmail', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.showCorrespondingEmail.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.showCorrespondingEmail.description'),
            'options' => [
                ['value' => 'hide', 'label' => __('plugins.themes.nusantaraReborn.option.hide')],
                ['value' => 'show', 'label' => __('plugins.themes.nusantaraReborn.option.show')],
            ],
            'default' => 'hide',
        ]);

        $this->addOption('showEditorialDates', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.showEditorialDates.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.showEditorialDates.description'),
            'options' => [
                ['value' => 'show', 'label' => __('plugins.themes.nusantaraReborn.option.show')],
                ['value' => 'hide', 'label' => __('plugins.themes.nusantaraReborn.option.hide')],
            ],
            'default' => 'show',
        ]);

        $this->addOption('showIssueAuthorAffiliations', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.showIssueAuthorAffiliations.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.showIssueAuthorAffiliations.description'),
            'options' => [
                ['value' => 'show', 'label' => __('plugins.themes.nusantaraReborn.option.show')],
                ['value' => 'hide', 'label' => __('plugins.themes.nusantaraReborn.option.hide')],
            ],
            'default' => 'show',
        ]);

        $this->addOption('showIssueArticleStats', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.showIssueArticleStats.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.showIssueArticleStats.description'),
            'options' => [
                ['value' => 'show', 'label' => __('plugins.themes.nusantaraReborn.option.show')],
                ['value' => 'hide', 'label' => __('plugins.themes.nusantaraReborn.option.hide')],
            ],
            'default' => 'show',
        ]);

        $this->addOption('showIssueSidebarStatsMap', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.nusantaraReborn.option.showIssueSidebarStatsMap.label'),
            'description' => __('plugins.themes.nusantaraReborn.option.showIssueSidebarStatsMap.description'),
            'options' => [
                ['value' => 'show', 'label' => __('plugins.themes.nusantaraReborn.option.show')],
                ['value' => 'hide', 'label' => __('plugins.themes.nusantaraReborn.option.hide')],
            ],
            'default' => 'show',
        ]);

        foreach (['socialWebsite', 'socialInstagram', 'socialYoutube', 'socialLinkedin', 'socialX', 'termsUrl'] as $name) {
            $this->addOption($name, 'FieldText', [
                'label' => __('plugins.themes.nusantaraReborn.option.' . $name . '.label'),
            ]);
        }

        // Styles: base design system, preset tokens, then the selected font mode.
        // Append filemtime query string so browsers immediately fetch updated theme assets.
        $this->addStyle('nusantaraReborn', $this->assetPathWithVersion('styles/nusantara.css'));
        $this->addStyle('nusantaraRebornPresets', $this->assetPathWithVersion('styles/presets.css'));
        $preset = $this->presetId();
        $this->addStyle('nusantaraRebornFontStack', $this->fontStackCss($preset), ['inline' => true]);
        if ($this->fontSource() === 'google') {
            $this->addStyle('nusantaraRebornFonts', $this->googleFontsUrl($preset), ['baseUrl' => '']);
        }

        // Progressive enhancement only; the parent Default Theme script still drives navigation.
        $this->addScript('nusantaraReborn', $this->assetPathWithVersion('js/nusantara.js'));

        HookRegistry::register('TemplateManager::display', [$this, 'assignTemplateVariables']);
        HookRegistry::register('TemplateManager::display', [$this, 'assignPageData']);
    }

    /**
     * Guide and Navigation warning shown at the top of the theme settings form, with the number
     * of items in the journal's Primary Navigation Menu.
     */
    protected function settingsGuideHtml()
    {
        $html = '<p>' . __('plugins.themes.nusantaraReborn.option.guide.intro') . '</p>'
            . '<div style="border-left:4px solid #B54708;background:#FFF6ED;padding:10px 14px;margin:10px 0;">'
            . '<p style="margin:0 0 6px;"><strong>⚠ ' . __('plugins.themes.nusantaraReborn.option.guide.navTitle') . '</strong></p>'
            . '<p style="margin:0;">' . __('plugins.themes.nusantaraReborn.option.guide.navBody') . '</p>';
        $count = $this->primaryMenuItemCount();
        if ($count === 0) {
            $html .= '<p style="margin:8px 0 0;color:#B42318;"><strong>' . __('plugins.themes.nusantaraReborn.option.guide.navEmpty') . '</strong></p>';
        } elseif ($count !== null) {
            $html .= '<p style="margin:8px 0 0;color:#067647;">' . __('plugins.themes.nusantaraReborn.option.guide.navStatus', ['count' => $count]) . '</p>';
        }
        return $html . '</div>';
    }

    /**
     * Items assigned to the Primary Navigation Menu of the current journal; null when unknown
     * (site level, frontend requests, or an unexpected error).
     */
    protected function primaryMenuItemCount()
    {
        try {
            $request = Application::get()->getRequest();
            $context = $request->getContext();
            if (!$context || $request->getRequestedPage() === null || in_array((string) $request->getRequestedPage(), ['', 'index', 'article', 'issue'], true)) {
                return null;
            }
            $menus = DAORegistry::getDAO('NavigationMenuDAO')->getByArea($context->getId(), 'primary')->toArray();
            if (!$menus) {
                return 0;
            }
            $assignments = DAORegistry::getDAO('NavigationMenuItemAssignmentDAO')->getByMenuId($menus[0]->getId())->toArray();
            return count($assignments);
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * @copydoc Plugin::getDisplayName()
     */
    public function getDisplayName()
    {
        return __('plugins.themes.nusantaraReborn.name');
    }

    /**
     * @copydoc Plugin::getDescription()
     */
    public function getDescription()
    {
        return __('plugins.themes.nusantaraReborn.description');
    }

    /**
     * Shared variables for every frontend page, plus head metadata.
     */
    public function assignTemplateVariables($hookName, $args)
    {
        // PKPThemeForm initialises every installed theme. Only the active one may change the page.
        if (!$this->isActive()) {
            return false;
        }

        $templateMgr = $args[0];
        $request = Application::get()->getRequest();
        $context = $request->getContext();
        $locale = AppLocale::getLocale();
        $themeUrl = rtrim($request->getBaseUrl(), '/') . '/' . $this->getPluginPath();
        $presetId = $this->presetId();
        $preset = $this->presets[$presetId];

        $hero1600 = $themeUrl . '/assets/heroes/' . $preset['hero'] . '-1600.webp';
        $hero960 = $themeUrl . '/assets/heroes/' . $preset['hero'] . '-960.webp';
        $heroUrl = $hero1600;
        $heroSrcset = $hero960 . ' 960w, ' . $hero1600 . ' 1600w';
        $usingCustomHero = false;

        // The journal's Homepage Image replaces the abstract preset background.
        $homepageImage = $context ? $context->getLocalizedData('homepageImage') : null;
        $publicFilesDir = $templateMgr->getTemplateVars('publicFilesDir');
        if (is_array($homepageImage) && !empty($homepageImage['uploadName']) && $publicFilesDir) {
            $heroUrl = rtrim($publicFilesDir, '/') . '/' . rawurlencode($homepageImage['uploadName']);
            $heroSrcset = '';
            $usingCustomHero = true;
        }

        $vars = [
            'nrColourScheme' => $presetId,
            'nrOrnaments' => $this->getOption('nusantaraOrnaments') === 'off' ? 'off' : 'subtle',
            'nrFontSource' => $this->fontSource(),
            'nrMetaColour' => $preset['metaColour'],
            'nrDefaultCoverUrl' => $themeUrl . '/assets/covers/' . $presetId . '.svg',
            'nrHeroImageUrl' => $heroUrl,
            'nrHeroImageSrcset' => $heroSrcset,
            'nrUsingCustomHero' => $usingCustomHero,
            'nrHeroCaption' => $this->localizedOption('heroCaption', $locale),
            'nrYear' => date('Y'),
            'nrOjsVersion' => $this->ojsVersion(),
            'nrIndexedIn' => $this->indexedInItems(),
            'nrTermsUrl' => $this->safeUrl($this->getOption('termsUrl')),
            'nrSocial' => array_filter([
                'website' => $this->safeUrl($this->getOption('socialWebsite')),
                'instagram' => $this->safeUrl($this->getOption('socialInstagram')),
                'youtube' => $this->safeUrl($this->getOption('socialYoutube')),
                'linkedin' => $this->safeUrl($this->getOption('socialLinkedin')),
                'x' => $this->safeUrl($this->getOption('socialX')),
            ]),
        ];

        if ($context) {
            $issnParts = [];
            if ($printIssn = trim((string) $context->getData('printIssn'))) {
                $issnParts[] = 'p-ISSN ' . $printIssn;
            }
            if ($onlineIssn = trim((string) $context->getData('onlineIssn'))) {
                $issnParts[] = 'e-ISSN ' . $onlineIssn;
            }
            $heroDescription = $this->localizedOption('heroDescription', $locale);
            if ($heroDescription === '') {
                $heroDescription = $this->cleanText($context->getLocalizedData('searchDescription'), 220);
            }
            $publisherLine = $this->localizedOption('publisherLine', $locale);
            if ($publisherLine === '') {
                $publisherLine = trim((string) $context->getData('publisherInstitution'));
            }
            $vars += [
                'nrTagline' => $this->localizedOption('journalTagline', $locale),
                'nrIssnLine' => implode('  |  ', $issnParts),
                'nrHeroDescription' => $heroDescription,
                'nrAboutExcerpt' => $this->cleanText($context->getLocalizedData('description') ?: $context->getLocalizedData('summary'), 560),
                'nrFeatureHighlights' => $this->featureHighlights($locale),
                'nrPublisherLine' => $publisherLine,
                'nrPublisherUrl' => $this->publisherUrl($context),
                'nrPublicationFrequencyLabel' => $this->localizedOption('publicationFrequencyLabel', $locale),
                'nrPeerReviewLabel' => $this->localizedOption('peerReviewLabel', $locale),
                'nrApcLabel' => $this->apcLabel($context, $locale),
                'nrLanguageLabel' => $this->languageLabel($context, $locale),
                'nrIndexingLabel' => $this->localizedOption('indexingLabel', $locale),
                'nrArchivingLabel' => $this->localizedOption('archivingLabel', $locale),
                'nrSubjectAreaLabel' => $this->localizedOption('subjectAreaLabel', $locale),
                'nrEditorInChiefName' => trim((string) $this->getOption('editorInChiefName')),
                'nrEditorInChiefRole' => $this->localizedOption('editorInChiefRole', $locale) ?: __('plugins.themes.nusantaraReborn.home.editorInChief'),
                'nrEditorInChiefAffiliation' => $this->localizedOption('editorInChiefAffiliation', $locale),
                'nrEditorInChiefPhoto' => $this->editorInChiefPhotoUrl($request),
                'nrEditorInChiefBio' => $this->localizedOption('editorInChiefBio', $locale),
            ];
        }

        $templateMgr->assign($vars);

        $this->addHeadHints($templateMgr, $request, $heroUrl, $heroSrcset);
        $this->addSeoMetadata($templateMgr, $request, $heroUrl, $publicFilesDir);

        return false;
    }

    /**
     * Page-specific data for the homepage, article, archive and editorial team templates.
     */
    public function assignPageData($hookName, $args)
    {
        if (!$this->isActive()) {
            return false;
        }
        $templateMgr = $args[0];
        $template = isset($args[1]) ? (string) $args[1] : '';
        $context = Application::get()->getRequest()->getContext();
        if (!$context) {
            return false;
        }

        switch ($template) {
            case 'frontend/pages/indexJournal.tpl':
                import('classes.submission.Submission'); // STATUS_PUBLISHED
                $latestLimit = $this->latestArticlesCount();
                $items = [];
                foreach ((array) $templateMgr->getTemplateVars('publishedSubmissions') as $section) {
                    foreach ((array) ($section['articles'] ?? []) as $article) {
                        if (count($items) >= $latestLimit) {
                            break 2;
                        }
                        if ((int) $article->getData('status') !== STATUS_PUBLISHED) {
                            continue;
                        }
                        $items[] = $this->articleCard($article, $section['title'] ?? '', $templateMgr->getTemplateVars('issue'));
                    }
                }
                $templateMgr->assign([
                    'nrHomeArticles' => $items,
                    'nrLatestArticlesCount' => $latestLimit,
                    'nrAnnouncements' => $this->homepageAnnouncements($templateMgr),
                ]);
                break;

            case 'frontend/pages/article.tpl':
                $article = $templateMgr->getTemplateVars('article');
                $publication = $templateMgr->getTemplateVars('publication');
                $templateMgr->assign('nrLicenseTerms', $this->richHtml((string) $context->getLocalizedData('licenseTerms')));
                if ($article && $publication) {
                    $templateMgr->assign($this->buildArticleData(
                        $context,
                        $article,
                        $publication,
                        (array) $templateMgr->getTemplateVars('primaryGalleys'),
                        $templateMgr->getTemplateVars('issue'),
                        (bool) $templateMgr->getTemplateVars('hasAccess'),
                        (bool) $templateMgr->getTemplateVars('restrictOnlyPdf')
                    ));
                }
                break;

            case 'frontend/pages/issue.tpl':
                $templateMgr->assign($this->buildIssueTocData(
                    (array) $templateMgr->getTemplateVars('publishedSubmissions'),
                    (int) $context->getId()
                ));
                break;

            case 'frontend/pages/issueArchive.tpl':
                $issues = $templateMgr->getTemplateVars('issues');
                if (is_array($issues) && $issues) {
                    $templateMgr->assign($this->buildArchiveData($issues, (int) $context->getId()));
                }
                break;

            case 'frontend/pages/navigationMenuItemViewContent.tpl':
                $templateMgr->assign('nrPageContent', $this->richHtml((string) $templateMgr->getTemplateVars('content')));
                break;

            case 'frontend/pages/editorialTeam.tpl':
                $html = trim((string) $context->getLocalizedData('editorialTeam'));
                $intro = '';
                if (preg_match('/^\s*(<p\b[^>]*>.*?<\/p>)(.*)$/is', $html, $m)) {
                    $intro = $m[1];
                    $html = $m[2];
                }
                $templateMgr->assign([
                    'nrEditorialIntro' => $intro,
                    'nrEditorialBody' => $this->richHtml($html),
                    'nrCountryMapJson' => json_encode($this->countryNameMap(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE),
                ]);
                break;
        }
        return false;
    }

    /**
     * Homepage announcements as plain arrays (OJS 3.3 announcement data objects).
     */
    protected function homepageAnnouncements($templateMgr)
    {
        $limit = (int) $templateMgr->getTemplateVars('numAnnouncementsHomepage');
        $announcements = $templateMgr->getTemplateVars('announcements');
        if (!$limit || !$announcements) {
            return [];
        }
        $list = is_array($announcements) ? $announcements : (method_exists($announcements, 'toArray') ? $announcements->toArray() : []);
        $items = [];
        foreach ($list as $announcement) {
            if (count($items) >= $limit) {
                break;
            }
            $datePosted = (string) $announcement->getDatePosted();
            $items[] = [
                'id' => (int) $announcement->getId(),
                'title' => trim((string) $announcement->getLocalizedTitle()),
                'summary' => $this->cleanText($announcement->getLocalizedDescriptionShort(), 240),
                'date' => $datePosted !== '' ? date('Y-m-d', strtotime($datePosted)) : '',
                'typeName' => $announcement->getTypeId() ? trim((string) $announcement->getAnnouncementTypeName()) : '',
            ];
        }
        return $items;
    }

    /**
     * Data for one article card: authors with affiliation numbers, flags and corresponding-author
     * marker, all available primary galleys (PDF, HTML, EPUB, XML, remote, etc.), DOI and image.
     */
    protected function articleCard($article, $sectionTitle, $issue)
    {
        $publication = $article->getCurrentPublication();
        list($authors) = $this->authorsWithAffiliations($publication);
        $coverUrl = '';
        if ($publication->getLocalizedData('coverImage')) {
            $coverUrl = $publication->getLocalizedCoverImageUrl($article->getData('contextId'));
        } elseif ($issue && $issue->getLocalizedCoverImageUrl()) {
            $coverUrl = $issue->getLocalizedCoverImageUrl();
        }
        $doi = trim((string) $publication->getStoredPubId('doi'));
        $doiUrl = $doi !== '' ? ('https://doi.org/' . preg_replace('#^https?://(dx\.)?doi\.org/#i', '', ltrim($doi, '/'))) : '';
        $rawGalleys = (array) $publication->getData('galleys');
        return [
            'article' => $article,
            'publication' => $publication,
            'sectionTitle' => $sectionTitle,
            'authors' => $authors,
            'pdf' => $this->findPdfGalley($rawGalleys),
            'galleys' => $this->buildGalleyItems($rawGalleys, (int) $article->getData('contextId')),
            'doi' => $doi,
            'doiUrl' => $doiUrl,
            'coverUrl' => $coverUrl,
        ];
    }

    /**
     * Normalise all primary/remote galleys of a publication with format-appropriate FontAwesome
     * icons so cards and issue TOCs render PDF, HTML, EPUB, XML/JATS, DOCX, Audio/Video, etc.
     */
    protected function buildGalleyItems(array $galleys, int $contextId): array
    {
        if (!$galleys) {
            return [];
        }
        static $primaryGenresByContext = [];
        if ($contextId && !array_key_exists($contextId, $primaryGenresByContext)) {
            try {
                $genreDao = DAORegistry::getDAO('GenreDAO');
                $genres = $genreDao ? $genreDao->getPrimaryByContextId($contextId)->toArray() : [];
                $primaryGenresByContext[$contextId] = array_map(function ($g) {
                    return (int) $g->getId();
                }, $genres);
            } catch (Throwable $e) {
                $primaryGenresByContext[$contextId] = [];
            }
        }
        $primaryGenreIds = $primaryGenresByContext[$contextId] ?? [];

        $out = [];
        foreach ($galleys as $galley) {
            if (!$galley) {
                continue;
            }
            $remoteUrl = trim((string) (method_exists($galley, 'getRemoteURL') ? $galley->getRemoteURL() : $galley->getData('urlRemote')));
            $file = $remoteUrl === '' ? $galley->getFile() : null;
            if ($remoteUrl === '' && $primaryGenreIds && !($file && in_array((int) $file->getGenreId(), $primaryGenreIds, true))) {
                continue;
            }
            $isPdf = (bool) $galley->isPdfGalley();
            $mime = strtolower((string) ($file ? $file->getData('mimetype') : ''));
            $label = trim((string) $galley->getGalleyLabel());
            $upper = strtoupper($label);
            $icon = 'fa-file-text-o';
            if ($isPdf || strpos($upper, 'PDF') !== false) {
                $icon = 'fa-file-pdf-o';
            } elseif ($remoteUrl !== '') {
                $icon = 'fa-external-link';
            } elseif (strpos($mime, 'html') !== false || strpos($upper, 'HTML') !== false) {
                $icon = 'fa-file-code-o';
            } elseif (strpos($mime, 'epub') !== false || strpos($upper, 'EPUB') !== false) {
                $icon = 'fa-book';
            } elseif (strpos($mime, 'xml') !== false || strpos($upper, 'XML') !== false || strpos($upper, 'JATS') !== false) {
                $icon = 'fa-code';
            } elseif (strpos($mime, 'word') !== false || strpos($upper, 'DOC') !== false) {
                $icon = 'fa-file-word-o';
            } elseif (strpos($mime, 'audio') !== false || strpos($upper, 'MP3') !== false || strpos($upper, 'AUDIO') !== false) {
                $icon = 'fa-volume-up';
            } elseif (strpos($mime, 'video') !== false || strpos($upper, 'MP4') !== false || strpos($upper, 'VIDEO') !== false) {
                $icon = 'fa-film';
            }
            $out[] = [
                'galley' => $galley,
                'id' => $galley->getId(),
                'bestId' => $galley->getBestGalleyId(),
                'label' => $label !== '' ? $label : 'File',
                'icon' => $icon,
                'isPdf' => $isPdf,
                'remoteUrl' => $remoteUrl !== '' ? $this->safeUrl($remoteUrl) : '',
            ];
        }
        return $out;
    }

    /**
     * Authors with numbered affiliations (shared affiliations share a number) and country flags.
     */
    protected function authorsWithAffiliations($publication)
    {
        $affiliations = [];
        $authors = [];
        $primaryId = (int) $publication->getData('primaryContactId');
        $userGroups = [];
        $userGroupDao = DAORegistry::getDAO('UserGroupDAO');
        foreach ((array) $publication->getData('authors') as $author) {
            $affiliation = trim((string) $author->getLocalizedData('affiliation'));
            $code = strtoupper(trim((string) $author->getCountry()));
            $valid = (bool) preg_match('/^[A-Z]{2}$/', $code);
            $country = $valid ? ($author->getCountryLocalized() ?: $code) : '';
            $flag = $valid ? $this->countryCodeToFlag($code) : '';
            $index = 0;
            if ($affiliation !== '') {
                if (!isset($affiliations[$affiliation])) {
                    $affiliations[$affiliation] = [
                        'index' => count($affiliations) + 1,
                        'name' => $affiliation,
                        'flag' => $flag,
                        'country' => $country,
                    ];
                }
                $index = $affiliations[$affiliation]['index'];
            }
            $groupName = '';
            if ($userGroupDao && ($groupId = (int) $author->getData('userGroupId'))) {
                if (!array_key_exists($groupId, $userGroups)) {
                    try {
                        $group = $userGroupDao->getById($groupId);
                        $userGroups[$groupId] = ($group && $group->getShowTitle()) ? trim((string) $group->getLocalizedName()) : '';
                    } catch (Throwable $e) {
                        $userGroups[$groupId] = '';
                    }
                }
                $groupName = $userGroups[$groupId];
            }
            $orcid = $this->safeUrl($author->getData('orcid'), ['https', 'http']);
            $authors[] = [
                'name' => $author->getFullName(),
                'affIndex' => $index,
                'affText' => '',
                'orcid' => $orcid,
                'email' => (string) $author->getEmail(),
                'countryCode' => $valid ? $code : '',
                'flag' => $flag,
                'country' => $country,
                'affiliation' => $affiliation,
                'userGroup' => $groupName,
                'isPrimary' => $primaryId && (int) $author->getId() === $primaryId,
            ];
        }
        $hasPrimary = false;
        foreach ($authors as $author) {
            if (!empty($author['isPrimary'])) {
                $hasPrimary = true;
                break;
            }
        }
        if (!$hasPrimary && $authors) {
            $authors[0]['isPrimary'] = true;
        }
        $numbered = count($affiliations) > 1;
        foreach ($authors as $i => $author) {
            if (!$numbered) {
                $authors[$i]['affIndex'] = 0;
            }
            $authors[$i]['affText'] = ($numbered && $authors[$i]['affIndex']) ? (string) $authors[$i]['affIndex'] : '';
        }
        return [$authors, array_values($affiliations)];
    }

    /**
     * Article landing page data.
     */
    protected function buildArticleData($context, $article, $publication, $primaryGalleys, $issue, bool $hasAccess = true, bool $restrictOnlyPdf = false)
    {
        import('classes.submission.Submission'); // STATUS_PUBLISHED, ARTICLE_ACCESS_OPEN
        list($authors, $affiliations) = $this->authorsWithAffiliations($publication);
        $isPublished = (int) $publication->getData('status') === STATUS_PUBLISHED;

        $corresponding = null;
        foreach ($authors as $author) {
            if ($author['isPrimary']) {
                $corresponding = $author;
            }
        }
        if (!$corresponding && $authors) {
            $corresponding = $authors[0];
        }
        if ($corresponding && $this->getOption('showCorrespondingEmail') !== 'show') {
            $corresponding['email'] = '';
        }

        $pdf = $this->findPdfGalley($primaryGalleys);
        $galley = $pdf ?: ($primaryGalleys ? reset($primaryGalleys) : null);
        $downloads = 0;
        foreach ($primaryGalleys as $primaryGalley) {
            $downloads += (int) $primaryGalley->getViews();
        }

        $doi = trim((string) $publication->getStoredPubId('doi'));
        $doiUrl = '';
        if ($doi !== '') {
            $pubIdPlugins = PluginRegistry::loadCategory('pubIds', true, $context->getId());
            if (is_array($pubIdPlugins) && isset($pubIdPlugins['doipubidplugin'])) {
                $doiUrl = $this->safeUrl($pubIdPlugins['doipubidplugin']->getResolvingURL($context->getId(), $doi));
            }
            if ($doiUrl === '') {
                $doiUrl = 'https://doi.org/' . preg_replace('#^https?://(dx\.)?doi\.org/#i', '', ltrim($doi, '/'));
            }
        }

        $request = Application::get()->getRequest();
        $isLatestPub = (int) $article->getData('currentPublicationId') === (int) $publication->getId();
        $pdfAccess = $hasAccess
            || (int) $context->getData('publishingMode') === PUBLISHING_MODE_OPEN
            || (int) $publication->getData('accessStatus') === ARTICLE_ACCESS_OPEN;

        $pdfEmbedUrl = '';
        $pdfDownloadUrl = '';
        $pdfViewUrl = '';
        if ($pdf && $pdfAccess) {
            $pdfFile = $pdf->getFile();
            if ($pdfFile) {
                $downloadPath = $isLatestPub
                    ? [$article->getBestId(), $pdf->getBestGalleyId(), $pdfFile->getId()]
                    : [$article->getBestId(), 'version', $publication->getId(), $pdf->getBestGalleyId(), $pdfFile->getId()];
                $viewPath = $isLatestPub
                    ? [$article->getBestId(), $pdf->getBestGalleyId()]
                    : [$article->getBestId(), 'version', $publication->getId(), $pdf->getBestGalleyId()];
                $pdfDownloadUrl = $request->url(null, 'article', 'download', $downloadPath);
                $pdfViewUrl = $request->url(null, 'article', 'view', $viewPath);

                $pdfJsPlugin = PluginRegistry::getPlugin('generic', 'pdfjsviewerplugin');
                if ($pdfJsPlugin && $pdfJsPlugin->getEnabled($context->getId())) {
                    $viewerBase = rtrim($request->getBaseUrl(), '/') . '/' . $pdfJsPlugin->getPluginPath() . '/pdf.js/web/viewer.html?file=';
                    $pdfEmbedUrl = $viewerBase . rawurlencode($pdfDownloadUrl);
                } else {
                    $pdfEmbedUrl = $pdfDownloadUrl;
                }
            }
        }

        $galleyDownloadUrl = '';
        $galleyViewUrl = '';
        if ($galley) {
            $remote = trim((string) (method_exists($galley, 'getRemoteURL') ? $galley->getRemoteURL() : $galley->getData('urlRemote')));
            if ($remote !== '') {
                $galleyViewUrl = $this->safeUrl($remote);
                $galleyDownloadUrl = $galleyViewUrl;
            } else {
                $gPath = $isLatestPub
                    ? [$article->getBestId(), $galley->getBestGalleyId()]
                    : [$article->getBestId(), 'version', $publication->getId(), $galley->getBestGalleyId()];
                $galleyViewUrl = $request->url(null, 'article', 'view', $gPath);
                $galleyDownloadUrl = $request->url(null, 'article', 'download', $gPath);
            }
        }

        return [
            'nrAuthors' => $authors,
            'nrAffiliations' => $affiliations,
            'nrCorresponding' => $corresponding,
            // Editorial milestone dates are shown for published versions only.
            'nrDates' => ($isPublished && $this->getOption('showEditorialDates') !== 'hide') ? $this->editorialDates($article, $publication) : [],
            'nrGalley' => $galley,
            'nrGalleySize' => $galley ? $this->galleyFileSize($galley) : '',
            'nrGalleyViewUrl' => $galleyViewUrl,
            'nrGalleyDownloadUrl' => $galleyDownloadUrl,
            'nrPdfGalley' => $pdf,
            'nrPdfEmbedUrl' => $pdfEmbedUrl,
            'nrPdfViewUrl' => $pdfViewUrl,
            'nrPdfDownloadUrl' => $pdfDownloadUrl,
            'nrViews' => number_format((int) $article->getViews()),
            'nrDownloads' => number_format($downloads),
            'nrDoi' => $doi,
            'nrDoiUrl' => $doiUrl,
            'nrLicenseName' => $this->licenseName((string) $publication->getData('licenseUrl')),
            'nrRelated' => $isPublished ? $this->relatedArticles($context, $article, $issue) : [],
        ];
    }

    /**
     * Issue table-of-contents metadata: numbered author affiliations + country flags +
     * corresponding-author indicator, all primary galleys, DOI links, batched per-article and
     * issue-wide View / Download statistics, and the offline ISO choropleth author country map.
     */
    protected function buildIssueTocData(array $publishedSubmissions, int $contextId): array
    {
        $showAffiliations = $this->getOption('showIssueAuthorAffiliations') !== 'hide';
        $showStats = $this->getOption('showIssueArticleStats') !== 'hide';
        $showSidebarStatsMap = $this->getOption('showIssueSidebarStatsMap') !== 'hide';

        $submissions = [];
        $submissionIds = [];
        foreach ($publishedSubmissions as $section) {
            foreach ((array) ($section['articles'] ?? []) as $article) {
                if (!$article || !method_exists($article, 'getId')) {
                    continue;
                }
                $sid = (int) $article->getId();
                $submissions[$sid] = $article;
                $submissionIds[] = $sid;
            }
        }

        $statsById = (($showStats || $showSidebarStatsMap) && $submissionIds)
            ? $this->batchUsageTotals($submissionIds, $contextId)
            : [];

        $items = [];
        $hasAnyCorresponding = false;
        $totalAuthors = 0;
        $totalViews = 0;
        $totalDownloads = 0;
        $statsAvailable = !empty($statsById);
        $countryTallies = [];

        foreach ($submissions as $sid => $article) {
            $publication = $article->getCurrentPublication();
            if (!$publication) {
                continue;
            }
            list($authors, $affiliations) = $this->authorsWithAffiliations($publication);
            $articleCountries = [];
            foreach ($authors as $author) {
                $totalAuthors++;
                if (!empty($author['isPrimary'])) {
                    $hasAnyCorresponding = true;
                }
                $code = $author['countryCode'] ?? '';
                if ($code === '') {
                    continue;
                }
                if (!isset($countryTallies[$code])) {
                    $countryTallies[$code] = [
                        'code' => $code,
                        'name' => preg_replace('/,\s*United Republic of$/i', '', (string) $author['country']),
                        'flag' => $author['flag'],
                        'authors' => 0,
                        'articles' => 0,
                    ];
                }
                $countryTallies[$code]['authors']++;
                $articleCountries[$code] = true;
            }
            foreach (array_keys($articleCountries) as $code) {
                $countryTallies[$code]['articles']++;
            }

            $doi = trim((string) $publication->getStoredPubId('doi'));
            $doiUrl = $doi !== '' ? ('https://doi.org/' . preg_replace('#^https?://(dx\.)?doi\.org/#i', '', ltrim($doi, '/'))) : '';
            $stat = $statsById[$sid] ?? null;
            if ($stat) {
                $totalViews += (int) $stat['rawViews'];
                $totalDownloads += (int) $stat['rawDownloads'];
            }
            $rawGalleys = (array) $publication->getData('galleys');
            $items[$sid] = [
                'authors' => $authors,
                'affiliations' => $affiliations,
                'galleys' => $this->buildGalleyItems($rawGalleys, $contextId),
                'doi' => $doi,
                'doiUrl' => $doiUrl,
                'views' => $stat ? $stat['views'] : null,
                'downloads' => $stat ? $stat['downloads'] : null,
            ];
        }

        uasort($countryTallies, function ($a, $b) {
            if ($b['authors'] !== $a['authors']) {
                return $b['authors'] <=> $a['authors'];
            }
            if ($b['articles'] !== $a['articles']) {
                return $b['articles'] <=> $a['articles'];
            }
            return strcmp($a['name'], $b['name']);
        });
        $countryList = array_values($countryTallies);

        $issueSummary = [
            'articles' => count($items),
            'authors' => $totalAuthors,
            'countries' => count($countryList),
            'views' => $statsAvailable ? number_format($totalViews) : null,
            'downloads' => $statsAvailable ? number_format($totalDownloads) : null,
        ];

        return [
            'nrIssueArticles' => $items,
            'nrIssueHasCorresponding' => $hasAnyCorresponding,
            'nrShowIssueAuthorAffiliations' => $showAffiliations,
            'nrShowIssueArticleStats' => $showStats,
            'nrShowIssueSidebarStatsMap' => $showSidebarStatsMap,
            'nrIssueSummary' => $issueSummary,
            'nrIssueCountries' => $countryList,
            'nrIssueWorldMapSvg' => ($showSidebarStatsMap && $countryList) ? $this->renderWorldMapSvg($countryTallies) : '',
        ];
    }

    /**
     * Render a self-contained Robinson-projection SVG world map highlighting active author
     * countries in dark theme ink with native SVG <title> tooltips.
     */
    protected function renderWorldMapSvg(array $activeByCode): string
    {
        static $mapData = null;
        if ($mapData === null) {
            $path = __DIR__ . '/assets/maps/world-iso2.json';
            $json = is_file($path) ? @file_get_contents($path) : false;
            $decoded = $json ? json_decode($json, true) : null;
            $mapData = (is_array($decoded) && !empty($decoded['countries'])) ? $decoded : [];
        }
        if (empty($mapData['countries'])) {
            return '';
        }
        $viewBox = $this->html($mapData['viewBox'] ?? '0 0 640 310');
        $svg = '<svg class="nr_world_map_svg" viewBox="' . $viewBox . '" role="img" aria-label="'
            . $this->html(__('plugins.themes.nusantaraReborn.issue.authorCountries')) . '">';

        $activePaths = '';
        foreach ($mapData['countries'] as $code => $d) {
            if (isset($activeByCode[$code])) {
                $entry = $activeByCode[$code];
                $authorLabel = $entry['authors'] === 1
                    ? __('plugins.themes.nusantaraReborn.issue.oneAuthor')
                    : __('plugins.themes.nusantaraReborn.issue.manyAuthors', ['count' => $entry['authors']]);
                $articleLabel = $entry['articles'] === 1
                    ? __('plugins.themes.nusantaraReborn.archive.oneArticle')
                    : __('plugins.themes.nusantaraReborn.archive.manyArticles', ['count' => $entry['articles']]);
                $tip = $entry['name'] . ': ' . $authorLabel . ' (' . $articleLabel . ')';
                $activePaths .= '<path class="nr_map_land is-active" data-country="' . $this->html($code) . '" d="' . $this->html($d) . '">'
                    . '<title>' . $this->html($tip) . '</title></path>';
            } else {
                $svg .= '<path class="nr_map_land" d="' . $this->html($d) . '"/>';
            }
        }
        $svg .= $activePaths . '</svg>';
        return $svg;
    }

    /**
     * Batch abstract views and file downloads for a list of submission IDs in a single SQL query
     * against OJS 3.3's metrics table (zero N+1 overhead).
     */
    protected function batchUsageTotals(array $submissionIds, int $contextId): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $submissionIds))));
        if (!$ids) {
            return [];
        }
        $raw = [];
        foreach ($ids as $sid) {
            $raw[$sid] = ['views' => 0, 'downloads' => 0];
        }
        try {
            $metricType = (string) Application::get()->getDefaultMetricType();
            $qb = \Illuminate\Database\Capsule\Manager::table('metrics')
                ->where('context_id', '=', $contextId)
                ->whereIn('submission_id', $ids)
                ->whereIn('assoc_type', [ASSOC_TYPE_SUBMISSION, ASSOC_TYPE_SUBMISSION_FILE]);
            if ($metricType !== '') {
                $qb->where('metric_type', '=', $metricType);
            }
            $rows = $qb->groupBy('submission_id', 'assoc_type')
                ->selectRaw('submission_id, assoc_type, SUM(metric) as total')
                ->get();
            foreach ($rows as $row) {
                $sid = (int) ($row->submission_id ?? 0);
                if (!isset($raw[$sid])) {
                    continue;
                }
                if ((int) $row->assoc_type === ASSOC_TYPE_SUBMISSION) {
                    $raw[$sid]['views'] += (int) $row->total;
                } elseif ((int) $row->assoc_type === ASSOC_TYPE_SUBMISSION_FILE) {
                    $raw[$sid]['downloads'] += (int) $row->total;
                }
            }
            $formatted = [];
            foreach ($raw as $sid => $counts) {
                $formatted[$sid] = [
                    'views' => number_format($counts['views']),
                    'downloads' => number_format($counts['downloads']),
                    'rawViews' => $counts['views'],
                    'rawDownloads' => $counts['downloads'],
                ];
            }
            return $formatted;
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * Received / revised / accepted / published dates. Only the date and type of the editor
     * decisions are read; no reviewer, comment or editor identity is exposed.
     */
    protected function editorialDates($article, $publication)
    {
        import('classes.workflow.EditorDecisionActionsManager'); // SUBMISSION_EDITOR_DECISION_* constants
        $dates = [
            'received' => $article->getData('dateSubmitted'),
            'revised' => null,
            'accepted' => null,
            'published' => $publication->getData('datePublished'),
        ];
        $revisionDecisions = [SUBMISSION_EDITOR_DECISION_PENDING_REVISIONS, SUBMISSION_EDITOR_DECISION_RESUBMIT];
        $decisions = DAORegistry::getDAO('EditDecisionDAO')->getEditorDecisions($article->getId());
        foreach ((array) $decisions as $decision) {
            $type = (int) $decision['decision'];
            if (in_array($type, $revisionDecisions, true)) {
                $dates['revised'] = max((string) $dates['revised'], (string) $decision['dateDecided']);
            } elseif ($type === SUBMISSION_EDITOR_DECISION_ACCEPT) {
                $dates['accepted'] = $decision['dateDecided'];
            }
        }
        return array_filter($dates);
    }

    /**
     * Up to three other published articles: same issue first, then the newest in the journal.
     */
    protected function relatedArticles($context, $article, $issue)
    {
        $items = [];
        $seen = [(int) $article->getId() => true];
        $queries = [];
        if ($issue && $issue->getPublished()) {
            $queries[] = ['contextId' => $context->getId(), 'issueIds' => [(int) $issue->getId()], 'status' => [STATUS_PUBLISHED], 'count' => 10, 'orderBy' => 'seq', 'orderDirection' => 'ASC'];
        }
        $queries[] = ['contextId' => $context->getId(), 'status' => [STATUS_PUBLISHED], 'count' => 10, 'orderBy' => 'datePublished', 'orderDirection' => 'DESC'];
        $sectionDao = DAORegistry::getDAO('SectionDAO');
        $issueDao = DAORegistry::getDAO('IssueDAO');
        foreach ($queries as $query) {
            foreach (Services::get('submission')->getMany($query) as $submission) {
                if (count($items) >= 3) {
                    break 2;
                }
                if (isset($seen[(int) $submission->getId()])) {
                    continue;
                }
                $seen[(int) $submission->getId()] = true;
                $publication = $submission->getCurrentPublication();
                if (!$publication || (int) $publication->getData('status') !== STATUS_PUBLISHED) {
                    continue;
                }
                $submissionIssue = $publication->getData('issueId') ? $issueDao->getById($publication->getData('issueId'), $context->getId()) : null;
                if ($submissionIssue && !$submissionIssue->getPublished()) {
                    continue;
                }
                $section = $sectionDao->getById($publication->getData('sectionId'));
                $card = $this->articleCard($submission, $section ? $section->getLocalizedTitle() : '', $submissionIssue);
                $card['issue'] = $submissionIssue;
                $items[] = $card;
            }
        }
        return $items;
    }

    /**
     * Human-readable size of a galley file, e.g. "1.2 MB" (OJS 3.3 file service, Flysystem 1).
     */
    protected function galleyFileSize($galley)
    {
        try {
            $submissionFile = $galley->getFile();
            if (!$submissionFile) {
                return '';
            }
            $fileService = Services::get('file');
            $file = $fileService->get($submissionFile->getData('fileId'));
            if (!$file) {
                return '';
            }
            $bytes = (int) $fileService->fs->getSize($file->path);
        } catch (Throwable $e) {
            return '';
        }
        if ($bytes <= 0) {
            return '';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        return round($bytes / pow(1024, $power), $power > 1 ? 1 : 0) . ' ' . $units[$power];
    }

    /**
     * Readable name for Creative Commons license URLs; empty for any other license.
     */
    protected function licenseName($url)
    {
        if (!preg_match('#creativecommons\.org/licenses/([a-z-]+)/([0-9.]+)#i', $url, $m)) {
            return '';
        }
        $names = [
            'by' => 'Attribution',
            'by-sa' => 'Attribution-ShareAlike',
            'by-nd' => 'Attribution-NoDerivatives',
            'by-nc' => 'Attribution-NonCommercial',
            'by-nc-sa' => 'Attribution-NonCommercial-ShareAlike',
            'by-nc-nd' => 'Attribution-NonCommercial-NoDerivatives',
        ];
        $code = strtolower($m[1]);
        if (!isset($names[$code])) {
            return '';
        }
        return 'Creative Commons ' . $names[$code] . ' ' . $m[2] . ' International (CC ' . strtoupper($code) . ' ' . $m[2] . ')';
    }

    /**
     * Archive data: issues grouped by year with article counts and page ranges.
     */
    protected function buildArchiveData($issues, $contextId)
    {
        // Without a custom issue order OJS returns the archive unordered; show the newest first.
        if (!DAORegistry::getDAO('IssueDAO')->customIssueOrderingExists($contextId)) {
            usort($issues, function ($a, $b) {
                $byDate = strcmp((string) $b->getDatePublished(), (string) $a->getDatePublished());
                if ($byDate !== 0) {
                    return $byDate;
                }
                return [(int) $b->getVolume(), (string) $b->getNumber()] <=> [(int) $a->getVolume(), (string) $a->getNumber()];
            });
        }

        $years = [];
        $stats = [];
        $issueIds = [];
        foreach ($issues as $issue) {
            $issueId = (int) $issue->getId();
            $issueIds[] = $issueId;
            $stats[$issueId] = ['articles' => 0, 'firstPage' => null, 'lastPage' => null];
            $year = (string) ($issue->getYear() ?: ($issue->getDatePublished() ? date('Y', strtotime($issue->getDatePublished())) : ''));
            if (!isset($years[$year])) {
                $years[$year] = ['year' => $year, 'issues' => []];
            }
            $years[$year]['issues'][] = $issue;
        }

        // One lightweight query (issue id + pages of each published article's current publication)
        // instead of loading full submission objects: journals with thousands of articles per issue
        // otherwise run ~23 queries per article and time out.
        if ($issueIds) {
            $rows = \Illuminate\Database\Capsule\Manager::table('submissions as s')
                ->join('publication_settings as pi', function ($join) {
                    $join->on('pi.publication_id', '=', 's.current_publication_id')
                        ->where('pi.setting_name', '=', 'issueId');
                })
                ->leftJoin('publication_settings as pp', function ($join) {
                    $join->on('pp.publication_id', '=', 's.current_publication_id')
                        ->where('pp.setting_name', '=', 'pages')
                        ->where('pp.locale', '=', '');
                })
                ->where('s.context_id', '=', (int) $contextId)
                ->where('s.status', '=', STATUS_PUBLISHED)
                ->whereIn('pi.setting_value', array_map('strval', $issueIds))
                ->select('pi.setting_value as issue_id', 'pp.setting_value as pages')
                ->get();
            foreach ($rows as $row) {
                $this->addArchiveStat($stats, (int) $row->issue_id, $row->pages);
            }
        }

        return ['nrArchiveYears' => array_values($years), 'nrArchiveStats' => $stats];
    }

    /**
     * Count one article and widen its issue's page range.
     */
    protected function addArchiveStat(array &$stats, $issueId, $pages)
    {
        if (!isset($stats[$issueId])) {
            return;
        }
        $stats[$issueId]['articles']++;
        if (preg_match_all('/\d+/', (string) $pages, $m) && $m[0]) {
            $first = (int) $m[0][0];
            $last = (int) end($m[0]);
            $stats[$issueId]['firstPage'] = $stats[$issueId]['firstPage'] === null ? $first : min($stats[$issueId]['firstPage'], $first);
            $stats[$issueId]['lastPage'] = $stats[$issueId]['lastPage'] === null ? $last : max($stats[$issueId]['lastPage'], $last);
        }
    }

    /**
     * Lower-case country names (English and local) mapped to ISO alpha-2 codes and flags.
     */
    protected function countryNameMap()
    {
        $map = [];
        $lower = function ($value) {
            return function_exists('mb_strtolower') ? mb_strtolower($value) : strtolower($value);
        };
        $isoCodes = new \Sokil\IsoCodes\IsoCodesFactory();
        foreach ($isoCodes->getCountries() as $country) {
            $code = $country->getAlpha2();
            $entry = ['code' => $code, 'flag' => $this->countryCodeToFlag($code)];
            $map[$lower($country->getName())] = $entry;
            $map[$lower($country->getLocalName())] = $entry;
        }
        $aliases = ['usa' => 'US', 'united states of america' => 'US', 'uk' => 'GB', 'england' => 'GB', 'south korea' => 'KR', 'korea' => 'KR', 'republic of korea' => 'KR', 'russia' => 'RU', 'vietnam' => 'VN', 'iran' => 'IR', 'taiwan' => 'TW', 'turkey' => 'TR', 'czech republic' => 'CZ', 'hong kong' => 'HK'];
        foreach ($aliases as $name => $code) {
            $map[$name] = ['code' => $code, 'flag' => $this->countryCodeToFlag($code)];
        }
        return $map;
    }

    protected function findPdfGalley($galleys)
    {
        foreach ((array) $galleys as $galley) {
            if ($galley && $galley->isPdfGalley()) {
                return $galley;
            }
        }
        return null;
    }

    /**
     * Convert an ISO 3166-1 alpha-2 code into a Unicode flag.
     */
    protected function countryCodeToFlag($code)
    {
        $code = strtoupper(trim((string) $code));
        if (!preg_match('/^[A-Z]{2}$/', $code)) {
            return '';
        }
        $flag = '';
        foreach (str_split($code) as $letter) {
            // Regional indicator symbol (4-byte UTF-8), built without mbstring.
            $cp = 127397 + ord($letter);
            $flag .= chr(0xF0 | ($cp >> 18)) . chr(0x80 | (($cp >> 12) & 0x3F)) . chr(0x80 | (($cp >> 6) & 0x3F)) . chr(0x80 | ($cp & 0x3F));
        }
        return $flag;
    }

    /**
     * Language row: theme option, otherwise the journal's submission languages.
     */
    protected function languageLabel($context, $locale)
    {
        $label = $this->localizedOption('languageLabel', $locale);
        if ($label !== '') {
            return $label;
        }
        $names = [];
        $all = AppLocale::getAllLocales();
        foreach ((array) $context->getData('supportedSubmissionLocales') as $submissionLocale) {
            if (isset($all[$submissionLocale])) {
                $names[] = preg_replace('/\s*\(.*\)$/', '', $all[$submissionLocale]);
            }
        }
        return implode(', ', array_unique($names));
    }

    /**
     * APC row: theme option, otherwise the OJS publication fee when payments are enabled.
     */
    protected function apcLabel($context, $locale)
    {
        $label = $this->localizedOption('apcLabel', $locale);
        if ($label !== '') {
            return $label;
        }
        $fee = (float) $context->getData('publicationFee');
        if ($context->getData('paymentsEnabled') && $fee > 0) {
            $currency = trim((string) $context->getData('currency'));
            return trim($currency . ' ' . number_format($fee, ($fee == floor($fee)) ? 0 : 2));
        }
        return '';
    }

    /**
     * Accept only https:// URLs for the Editor-in-Chief photo, or same-host http(s) URLs so
     * local OJS media library uploads work during development while external http:// URLs stay blocked.
     */
    protected function editorInChiefPhotoUrl($request): string
    {
        $raw = trim((string) $this->getOption('editorInChiefPhoto'));
        if ($https = $this->safeUrl($raw, ['https'])) {
            return $https;
        }
        if ($http = $this->safeUrl($raw, ['http'])) {
            $baseHost = strtolower((string) parse_url((string) $request->getBaseUrl(), PHP_URL_HOST));
            $photoHost = strtolower((string) parse_url($http, PHP_URL_HOST));
            if ($baseHost !== '' && $baseHost === $photoHost) {
                return $http;
            }
        }
        return '';
    }

    /**
     * Publisher URL: theme option only. No institutional default.
     */
    protected function publisherUrl($context)
    {
        return $this->safeUrl($this->getOption('publisherUrl'));
    }

    /**
     * Installed OJS version as major.minor.revision (e.g. 3.3.0).
     */
    protected function ojsVersion()
    {
        $version = Application::get()->getCurrentVersion();
        return $version ? $version->getMajor() . '.' . $version->getMinor() . '.' . $version->getRevision() : '';
    }

    /**
     * Up to four short highlights, separated by semicolons. Hidden when empty.
     */
    protected function featureHighlights($locale)
    {
        $icons = ['fa-globe', 'fa-leaf', 'fa-users', 'fa-bar-chart'];
        $items = [];
        foreach (preg_split('/\s*;\s*/', $this->localizedOption('featureHighlights', $locale)) as $label) {
            $label = trim($label);
            if ($label === '' || count($items) >= count($icons)) {
                continue;
            }
            $items[] = ['label' => $label, 'icon' => $icons[count($items)]];
        }
        return $items;
    }

    /**
     * "Indexed in" footer entries, one per line: "Name | https://url" (URL optional).
     */
    protected function indexedInItems()
    {
        $items = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->getOption('indexedIn')) as $line) {
            $parts = array_map('trim', explode('|', $line, 2));
            if ($parts[0] === '') {
                continue;
            }
            $items[] = [
                'name' => $this->cleanText($parts[0], 80),
                'url' => isset($parts[1]) ? $this->safeUrl($parts[1]) : '',
            ];
        }
        return $items;
    }

    /**
     * Font preconnect (Google mode only) and the homepage hero preload.
     */
    protected function addHeadHints($templateMgr, $request, $heroUrl, $heroSrcset)
    {
        if ($this->fontSource() === 'google') {
            $templateMgr->addHeader('nrPreconnectFonts', '<link rel="preconnect" href="https://fonts.googleapis.com">');
            $templateMgr->addHeader('nrPreconnectFontsStatic', '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
        }
        if ($request->getContext() && in_array((string) $request->getRequestedPage(), ['', 'index'], true)) {
            $preload = '<link rel="preload" as="image" href="' . $this->html($heroUrl) . '"';
            if ($heroSrcset) {
                $preload .= ' imagesrcset="' . $this->html($heroSrcset) . '" imagesizes="100vw"';
            }
            $templateMgr->addHeader('nrHeroPreload', $preload . ' fetchpriority="high">');
        }
    }

    /**
     * Canonical, Open Graph, scholarly link relations and JSON-LD (Periodical, PublicationIssue,
     * ScholarlyArticle, CollectionPage and BreadcrumbList) for the journal homepage, published
     * article landing pages, issue TOC pages and issue archives. Google Scholar (citation_*) and
     * Dublin Core (DC.*) tags stay with their core OJS plugins; nothing here replaces or disables
     * them. Empty values are omitted, never filled with defaults.
     */
    protected function addSeoMetadata($templateMgr, $request, $heroUrl, $publicFilesDir)
    {
        $context = $request->getContext();
        if (!$context) {
            return;
        }

        $page = (string) $request->getRequestedPage();
        $op = (string) $request->getRequestedOp();
        $journalName = trim((string) $context->getLocalizedName());
        $journalUrl = $request->url(null, 'index');
        $searchDescription = trim((string) $context->getLocalizedData('searchDescription'));
        $journalDescription = $searchDescription !== ''
            ? $this->cleanText($searchDescription, 300)
            : $this->cleanText($context->getLocalizedData('description') ?: $context->getLocalizedData('summary'), 300);
        $logo = $context->getLocalizedData('pageHeaderLogoImage');
        $logoUrl = (is_array($logo) && !empty($logo['uploadName']) && $publicFilesDir)
            ? rtrim($publicFilesDir, '/') . '/' . rawurlencode($logo['uploadName'])
            : '';

        $templateMgr->addHeader('nrGeneratorTheme', '<meta name="generator-theme" content="NusantaraReborn">');
        $templateMgr->addHeader('nrOgSiteName', '<meta property="og:site_name" content="' . $this->html($journalName) . '">');
        $templateMgr->addHeader('nrOgLocale', '<meta property="og:locale" content="' . $this->html(AppLocale::getLocale()) . '">');

        if ($page === 'index' || $page === '') {
            $templateMgr->addHeader('nrCanonical', '<link rel="canonical" href="' . $this->html($journalUrl) . '">');
            // OJS prints the search description itself; only fill the gap when it is empty.
            if ($searchDescription === '' && $journalDescription !== '') {
                $templateMgr->addHeader('nrDescription', '<meta name="description" content="' . $this->html($journalDescription) . '">');
            }
            $this->addOpenGraph($templateMgr, [
                'type' => 'website',
                'title' => $journalName,
                'description' => $journalDescription,
                'url' => $journalUrl,
                'image' => $heroUrl,
            ]);
            $this->addJsonLd($templateMgr, 'nrJournalJsonLd', $this->buildJournalJsonLd($context, $journalUrl, $journalName, $journalDescription, $logoUrl));
            return;
        }

        if ($page === 'article' && $op === 'view') {
            import('classes.submission.Submission'); // STATUS_PUBLISHED, ARTICLE_ACCESS_OPEN
            // Historical versions are noindexed by OJS; galley views are not landing pages.
            $requestArgs = $request->getRequestedArgs();
            if (count($requestArgs) > 1 && $requestArgs[1] === 'version') {
                return;
            }
            $article = $templateMgr->getTemplateVars('article');
            $publication = $templateMgr->getTemplateVars('publication');
            $galley = $templateMgr->getTemplateVars('galley');
            if (!$article || !$publication || $galley || (int) $publication->getData('status') !== STATUS_PUBLISHED) {
                return;
            }

            $issue = $templateMgr->getTemplateVars('issue');
            $section = $templateMgr->getTemplateVars('section');
            $articleUrl = $request->url(null, 'article', 'view', [$article->getBestId()]);
            $title = trim(strip_tags((string) $publication->getLocalizedFullTitle()));
            $abstract = $this->cleanText($publication->getLocalizedData('abstract'), 320);
            $articleImage = $publication->getLocalizedData('coverImage') ? (string) $publication->getLocalizedCoverImageUrl($context->getId()) : '';
            if ($articleImage === '' && $issue && $issue->getPublished() && $issue->getLocalizedCoverImageUrl()) {
                $articleImage = (string) $issue->getLocalizedCoverImageUrl();
            }
            if ($articleImage === '' && $logoUrl !== '') {
                $articleImage = $logoUrl;
            }

            $templateMgr->addHeader('nrCanonical', '<link rel="canonical" href="' . $this->html($articleUrl) . '">');
            if ($abstract !== '') {
                $templateMgr->addHeader('nrDescription', '<meta name="description" content="' . $this->html($abstract) . '">');
            }
            if ($licenseUrl = $this->safeUrl($publication->getData('licenseUrl'))) {
                $templateMgr->addHeader('nrLicenseLink', '<link rel="license" href="' . $this->html($licenseUrl) . '">');
            }

            $isOpenAccess = (int) $context->getData('publishingMode') === PUBLISHING_MODE_OPEN
                || (int) $publication->getData('accessStatus') === ARTICLE_ACCESS_OPEN;
            $pdfDownloadUrl = '';
            if ($isOpenAccess) {
                $pdfGalley = $this->findPdfGalley((array) $publication->getData('galleys'));
                $pdfFile = $pdfGalley ? $pdfGalley->getFile() : null;
                if ($pdfGalley && $pdfFile) {
                    $pdfDownloadUrl = $request->url(null, 'article', 'download', [$article->getBestId(), $pdfGalley->getBestGalleyId(), $pdfFile->getId()]);
                }
            }

            $this->addOpenGraph($templateMgr, [
                'type' => 'article',
                'title' => $title,
                'description' => $abstract,
                'url' => $articleUrl,
                'image' => $articleImage,
            ]);
            if ($datePublished = $publication->getData('datePublished')) {
                $templateMgr->addHeader('nrOgArticlePublished', '<meta property="article:published_time" content="' . $this->html(date('Y-m-d', strtotime($datePublished))) . '">');
            }
            if ($section && ($sectionTitle = trim((string) $section->getLocalizedTitle())) !== '') {
                $templateMgr->addHeader('nrOgArticleSection', '<meta property="article:section" content="' . $this->html($sectionTitle) . '">');
            }

            $this->addJsonLd($templateMgr, 'nrArticleJsonLd', $this->buildArticleJsonLd(
                $article,
                $publication,
                $issue,
                $section,
                $context,
                $articleUrl,
                $journalUrl,
                $journalName,
                $articleImage,
                $isOpenAccess,
                $pdfDownloadUrl
            ));

            $crumbs = [
                ['name' => $journalName, 'url' => $journalUrl],
                ['name' => __('navigation.archives'), 'url' => $request->url(null, 'issue', 'archive')],
            ];
            if ($issue && $issue->getPublished()) {
                $crumbs[] = [
                    'name' => trim(strip_tags((string) $issue->getIssueIdentification())),
                    'url' => $request->url(null, 'issue', 'view', [$issue->getBestIssueId()]),
                ];
            }
            $crumbs[] = ['name' => $title, 'url' => $articleUrl];
            $this->addJsonLd($templateMgr, 'nrBreadcrumbJsonLd', $this->buildBreadcrumbJsonLd($crumbs));
            return;
        }

        if ($page === 'issue' && ($op === 'view' || $op === 'current')) {
            $issue = $templateMgr->getTemplateVars('issue');
            if ($issue && $issue->getPublished()) {
                $issueUrl = $request->url(null, 'issue', 'view', [$issue->getBestIssueId()]);
                $issueIdent = trim(strip_tags((string) $issue->getIssueIdentification()));
                $issueDesc = $this->cleanText($issue->getLocalizedDescription(), 300);
                if ($issueDesc === '') {
                    $issueDesc = $this->cleanText($issueIdent . ' — ' . $journalName . ($journalDescription !== '' ? '. ' . $journalDescription : ''), 300);
                }
                $issueImage = (string) $issue->getLocalizedCoverImageUrl();
                if ($issueImage === '') {
                    $issueImage = $logoUrl !== '' ? $logoUrl : $heroUrl;
                }
                $templateMgr->addHeader('nrCanonical', '<link rel="canonical" href="' . $this->html($issueUrl) . '">');
                if ($issueDesc !== '') {
                    $templateMgr->addHeader('nrDescription', '<meta name="description" content="' . $this->html($issueDesc) . '">');
                }
                $this->addOpenGraph($templateMgr, [
                    'type' => 'website',
                    'title' => $issueIdent . ' | ' . $journalName,
                    'description' => $issueDesc,
                    'url' => $issueUrl,
                    'image' => $issueImage,
                ]);
                $this->addJsonLd($templateMgr, 'nrIssueJsonLd', $this->buildIssueJsonLd(
                    $issue,
                    $context,
                    $issueUrl,
                    $issueIdent,
                    $issueDesc,
                    $issueImage,
                    $journalUrl,
                    $journalName
                ));
                $this->addJsonLd($templateMgr, 'nrBreadcrumbJsonLd', $this->buildBreadcrumbJsonLd([
                    ['name' => $journalName, 'url' => $journalUrl],
                    ['name' => __('navigation.archives'), 'url' => $request->url(null, 'issue', 'archive')],
                    ['name' => $issueIdent, 'url' => $issueUrl],
                ]));
            }
            return;
        }

        if ($page === 'issue' && $op === 'archive') {
            $requestArgs = $request->getRequestedArgs();
            $pageNum = isset($requestArgs[0]) ? max(1, (int) $requestArgs[0]) : 1;
            $archiveUrl = $pageNum > 1
                ? $request->url(null, 'issue', 'archive', [$pageNum])
                : $request->url(null, 'issue', 'archive');
            $archiveTitle = __('navigation.archives') . ' | ' . $journalName;
            $archiveDesc = $this->cleanText(__('plugins.themes.nusantaraReborn.archive.intro', ['journal' => $journalName]) . ($journalDescription !== '' ? ' ' . $journalDescription : ''), 300);
            $templateMgr->addHeader('nrCanonical', '<link rel="canonical" href="' . $this->html($archiveUrl) . '">');
            if ($archiveDesc !== '') {
                $templateMgr->addHeader('nrDescription', '<meta name="description" content="' . $this->html($archiveDesc) . '">');
            }
            $this->addOpenGraph($templateMgr, [
                'type' => 'website',
                'title' => $archiveTitle,
                'description' => $archiveDesc,
                'url' => $archiveUrl,
                'image' => $logoUrl !== '' ? $logoUrl : $heroUrl,
            ]);
            $this->addJsonLd($templateMgr, 'nrArchiveJsonLd', [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                '@id' => $archiveUrl . '#archive',
                'url' => $archiveUrl,
                'name' => $archiveTitle,
                'description' => $archiveDesc,
                'isPartOf' => [
                    '@type' => 'Periodical',
                    '@id' => $journalUrl . '#journal',
                    'name' => $journalName,
                    'url' => $journalUrl,
                ],
            ]);
            $this->addJsonLd($templateMgr, 'nrBreadcrumbJsonLd', $this->buildBreadcrumbJsonLd([
                ['name' => $journalName, 'url' => $journalUrl],
                ['name' => __('navigation.archives'), 'url' => $archiveUrl],
            ]));
        }
    }

    protected function addOpenGraph($templateMgr, $data)
    {
        foreach (['type', 'title', 'description', 'url', 'image'] as $key) {
            if (!empty($data[$key])) {
                $templateMgr->addHeader('nrOg' . ucfirst($key), '<meta property="og:' . $key . '" content="' . $this->html($data[$key]) . '">');
            }
        }
        $templateMgr->addHeader('nrTwitterCard', '<meta name="twitter:card" content="' . (!empty($data['image']) ? 'summary_large_image' : 'summary') . '">');
    }

    protected function addJsonLd($templateMgr, $key, $data)
    {
        if (!$data) {
            return;
        }
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($json) {
            $templateMgr->addHeader($key, '<script type="application/ld+json">' . $json . '</script>');
        }
    }

    /**
     * Periodical + publisher + website graph. The publisher node exists only when the journal
     * names its publisher in OJS (Settings > Journal > Publisher).
     */
    protected function buildJournalJsonLd($context, $journalUrl, $journalName, $description, $logoUrl)
    {
        $periodical = [
            '@type' => 'Periodical',
            '@id' => $journalUrl . '#journal',
            'name' => $journalName,
            'url' => $journalUrl,
        ];
        if ($description !== '') {
            $periodical['description'] = $description;
        }
        if ($issns = $this->issns($context)) {
            $periodical['issn'] = count($issns) === 1 ? $issns[0] : $issns;
        }
        if ((int) $context->getData('publishingMode') === PUBLISHING_MODE_OPEN) {
            $periodical['isAccessibleForFree'] = true;
        }

        $graph = [$periodical];
        $publisherName = trim((string) $context->getData('publisherInstitution'));
        if ($publisherName !== '') {
            $publisher = ['@type' => 'Organization', '@id' => $journalUrl . '#publisher', 'name' => $publisherName];
            if ($publisherUrl = $this->safeUrl($this->getOption('publisherUrl'))) {
                $publisher['url'] = $publisherUrl;
            }
            if ($logoUrl) {
                $publisher['logo'] = ['@type' => 'ImageObject', 'url' => $logoUrl];
            }
            $graph[0]['publisher'] = ['@id' => $journalUrl . '#publisher'];
            $graph[] = $publisher;
        }
        $graph[] = ['@type' => 'WebSite', '@id' => $journalUrl . '#website', 'name' => $journalName, 'url' => $journalUrl];

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    protected function buildIssueJsonLd($issue, $context, $issueUrl, $issueIdent, $issueDesc, $issueImage, $journalUrl, $journalName)
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'PublicationIssue',
            '@id' => $issueUrl . '#issue',
            'url' => $issueUrl,
            'name' => $issueIdent,
            'isPartOf' => [
                '@type' => 'Periodical',
                '@id' => $journalUrl . '#journal',
                'name' => $journalName,
                'url' => $journalUrl,
            ],
        ];
        if ($issns = $this->issns($context)) {
            $data['isPartOf']['issn'] = count($issns) === 1 ? $issns[0] : $issns;
        }
        if ($issueDesc !== '') {
            $data['description'] = $issueDesc;
        }
        if ($issue->getShowVolume() && $issue->getVolume()) {
            $data['volumeNumber'] = (string) $issue->getVolume();
        }
        if ($issue->getShowNumber() && $issue->getNumber()) {
            $data['issueNumber'] = (string) $issue->getNumber();
        }
        if ($datePublished = $issue->getDatePublished()) {
            $data['datePublished'] = date('Y-m-d', strtotime($datePublished));
        }
        if ($issueImage !== '') {
            $data['image'] = $issueImage;
        }
        if ((int) $context->getData('publishingMode') === PUBLISHING_MODE_OPEN) {
            $data['isAccessibleForFree'] = true;
        }
        if ($doi = trim((string) $issue->getStoredPubId('doi'))) {
            $data['identifier'] = ['@type' => 'PropertyValue', 'propertyID' => 'DOI', 'value' => $doi];
            $data['sameAs'] = 'https://doi.org/' . preg_replace('#^https?://(dx\.)?doi\.org/#i', '', ltrim($doi, '/'));
        }
        return $data;
    }

    protected function buildBreadcrumbJsonLd(array $crumbs)
    {
        $list = [];
        $pos = 1;
        foreach ($crumbs as $crumb) {
            $name = trim((string) ($crumb['name'] ?? ''));
            $url = trim((string) ($crumb['url'] ?? ''));
            if ($name === '' || $url === '') {
                continue;
            }
            $list[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $name,
                'item' => $url,
            ];
        }
        if (count($list) < 2) {
            return [];
        }
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    protected function buildArticleJsonLd($article, $publication, $issue, $section, $context, $articleUrl, $journalUrl, $journalName, $fallbackImage = '', $isOpenAccess = false, $pdfDownloadUrl = '')
    {
        $periodical = [
            '@type' => 'Periodical',
            '@id' => $journalUrl . '#journal',
            'name' => $journalName,
            'url' => $journalUrl,
        ];
        if ($issns = $this->issns($context)) {
            $periodical['issn'] = count($issns) === 1 ? $issns[0] : $issns;
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'ScholarlyArticle',
            '@id' => $articleUrl . '#article',
            'mainEntityOfPage' => $articleUrl,
            'url' => $articleUrl,
            'headline' => trim(strip_tags((string) $publication->getLocalizedFullTitle())),
            'isPartOf' => $periodical,
        ];
        if ($isOpenAccess) {
            $data['isAccessibleForFree'] = true;
        }
        if ($section && ($sectionTitle = trim((string) $section->getLocalizedTitle())) !== '') {
            $data['articleSection'] = $sectionTitle;
        }
        if ($language = substr((string) ($publication->getData('locale') ?: $article->getLocale()), 0, 2)) {
            $data['inLanguage'] = $language;
        }
        $publisherName = trim((string) $context->getData('publisherInstitution'));
        if ($publisherName !== '') {
            $data['publisher'] = ['@type' => 'Organization', 'name' => $publisherName];
            if ($publisherUrl = $this->safeUrl($this->getOption('publisherUrl'))) {
                $data['publisher']['url'] = $publisherUrl;
            }
        }

        $abstract = $this->cleanText($publication->getLocalizedData('abstract'));
        if ($abstract !== '') {
            $data['abstract'] = $abstract;
            $data['description'] = $this->cleanText($abstract, 320);
        }
        if ($datePublished = $publication->getData('datePublished')) {
            $data['datePublished'] = date('Y-m-d', strtotime($datePublished));
        }
        if ($dateModified = $publication->getData('lastModified')) {
            $data['dateModified'] = date('c', strtotime($dateModified));
        }
        if ($license = $this->safeUrl($publication->getData('licenseUrl'))) {
            $data['license'] = $license;
        }
        if ($pages = trim((string) $publication->getData('pages'))) {
            $data['pagination'] = $pages;
            if (preg_match('/^([A-Za-z0-9]+)\s*[-–—]\s*([A-Za-z0-9]+)$/', $pages, $pm)) {
                $data['pageStart'] = $pm[1];
                $data['pageEnd'] = $pm[2];
            }
        }
        if ($issue && $issue->getPublished()) {
            if ($issue->getShowVolume() && $issue->getVolume()) {
                $data['volumeNumber'] = (string) $issue->getVolume();
            }
            if ($issue->getShowNumber() && $issue->getNumber()) {
                $data['issueNumber'] = (string) $issue->getNumber();
            }
        }

        $authors = [];
        foreach ((array) $publication->getData('authors') as $author) {
            $person = ['@type' => 'Person', 'name' => $author->getFullName(false)];
            if ($affiliation = trim((string) $author->getLocalizedData('affiliation'))) {
                $person['affiliation'] = ['@type' => 'Organization', 'name' => $this->cleanText($affiliation)];
            }
            if ($orcid = $this->safeUrl($author->getData('orcid'))) {
                $person['sameAs'] = $orcid;
            }
            $authors[] = $person;
        }
        if ($authors) {
            $data['author'] = $authors;
        }

        // OJS 3.3 keeps keywords in the controlled-vocabulary DAO; read the current locale.
        $keywordDao = DAORegistry::getDAO('SubmissionKeywordDAO');
        $keywords = $keywordDao ? $keywordDao->getKeywords($publication->getId(), [AppLocale::getLocale()]) : [];
        if ($keywords = $this->flattenLocalizedValues($keywords)) {
            $data['keywords'] = $keywords;
        }

        if ($fallbackImage !== '') {
            $data['image'] = $fallbackImage;
        }

        if ($pdfDownloadUrl !== '') {
            $data['encoding'] = [
                '@type' => 'MediaObject',
                'contentUrl' => $pdfDownloadUrl,
                'encodingFormat' => 'application/pdf',
            ];
        }

        if ($doi = trim((string) $publication->getStoredPubId('doi'))) {
            $data['identifier'] = ['@type' => 'PropertyValue', 'propertyID' => 'DOI', 'value' => $doi];
            $data['sameAs'] = 'https://doi.org/' . preg_replace('#^https?://(dx\.)?doi\.org/#i', '', ltrim($doi, '/'));
        }

        return $data;
    }

    protected function issns($context)
    {
        return array_values(array_filter([
            trim((string) $context->getData('printIssn')),
            trim((string) $context->getData('onlineIssn')),
        ]));
    }

    protected function flattenLocalizedValues($values)
    {
        $out = [];
        foreach ((array) $values as $localeValues) {
            foreach ((array) $localeValues as $value) {
                $value = trim((string) $value);
                if ($value !== '') {
                    $out[] = $value;
                }
            }
        }
        return array_values(array_unique($out));
    }

    protected function cleanText($value, $limit = 0)
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if (!$limit || $text === '') {
            return $text;
        }
        if (function_exists('mb_strlen')) {
            return mb_strlen($text, 'UTF-8') > $limit ? rtrim(mb_substr($text, 0, $limit - 1, 'UTF-8')) . '…' : $text;
        }
        return strlen($text) > $limit ? rtrim(substr($text, 0, $limit - 3)) . '...' : $text;
    }

    /**
     * Sanitise journal-manager HTML (Editorial Team, Custom Pages, license terms) with the
     * HTMLPurifier instance OJS ships. The allowlist is the server's [security] allowed_html plus
     * structural tags these pages rely on (headings, tables, blockquote). Scripts, iframes, style
     * and event attributes are always removed. Security audit T-1.
     */
    protected function richHtml($html)
    {
        static $purifier = null;
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }
        if ($purifier === null) {
            $allowed = trim((string) Config::getVar('security', 'allowed_html'));
            $extra = 'h2,h3,h4,h5,h6,blockquote,hr,span,div,small,abbr[title],'
                . 'table,caption,thead,tbody,tfoot,tr,th[colspan|rowspan|scope],td[colspan|rowspan],'
                . 'a[href|target|title|rel],img[src|alt|width|height]';
            $config = HTMLPurifier_Config::createDefault();
            $config->set('Core.Encoding', 'UTF-8');
            $config->set('HTML.Doctype', 'HTML 4.01 Transitional');
            $config->set('HTML.Allowed', ($allowed !== '' ? $allowed . ',' : '') . $extra);
            $config->set('Attr.AllowedFrameTargets', ['_blank']);
            $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
            $cachePath = Core::getBaseDir() . '/cache';
            if (is_dir($cachePath) && is_writable($cachePath)) {
                $config->set('Cache.SerializerPath', $cachePath);
            } else {
                $config->set('Cache.DefinitionImpl', null);
            }
            $purifier = new HTMLPurifier($config);
        }
        return $purifier->purify($html);
    }

    protected function html($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Accept only absolute http(s) URLs; anything else (javascript:, data:, relative) is dropped.
     */
    protected function safeUrl($value, $schemes = ['http', 'https'])
    {
        $value = trim((string) $value);
        if ($value === '' || !filter_var($value, FILTER_VALIDATE_URL)) {
            return '';
        }
        return in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), $schemes, true) ? $value : '';
    }

    /**
     * A theme option in the current locale, then the journal primary locale, then any locale.
     */
    protected function localizedOption($name, $locale)
    {
        $value = $this->getOption($name);
        if (!is_array($value)) {
            return trim((string) $value);
        }
        $context = Application::get()->getRequest()->getContext();
        $order = [$locale];
        if ($context) {
            $order[] = $context->getPrimaryLocale();
        }
        foreach ($order as $candidateLocale) {
            if (!empty($value[$candidateLocale]) && trim((string) $value[$candidateLocale]) !== '') {
                return trim((string) $value[$candidateLocale]);
            }
        }
        foreach ($value as $candidate) {
            if (trim((string) $candidate) !== '') {
                return trim((string) $candidate);
            }
        }
        return '';
    }

    protected function latestArticlesCount(): int
    {
        $val = (int) $this->getOption('latestArticlesCount');
        return in_array($val, [3, 4, 5], true) ? $val : 3;
    }

    /**
     * Relative asset path with a modification-time query parameter so browsers never stay stuck
     * on an outdated cached stylesheet or script when theme files change.
     */
    protected function assetPathWithVersion(string $relativePath): string
    {
        $mtime = @filemtime(__DIR__ . '/' . ltrim($relativePath, '/'));
        return $mtime ? ($relativePath . '?v=' . $mtime) : $relativePath;
    }

    protected function presetId()
    {
        $id = (string) $this->getOption('colourScheme');
        return isset($this->presets[$id]) ? $id : self::DEFAULT_PRESET;
    }

    protected function fontSource()
    {
        return $this->getOption('fontSource') === 'google' ? 'google' : 'system';
    }

    /**
     * Font stacks for the selected mode. System mode references no web font at all.
     */
    protected function fontStackCss($presetId)
    {
        $serif = self::SYSTEM_SERIF;
        $sans = self::SYSTEM_SANS;
        if ($this->fontSource() === 'google') {
            $preset = $this->presets[$presetId];
            $serif = '"' . $preset['serif'] . '", ' . $serif;
            $sans = '"' . $preset['sans'] . '", ' . $sans;
        }
        return 'body.nr_theme{--nr-font-serif:' . $serif . ';--nr-font-ui:' . $sans . ';}';
    }

    protected function googleFontsUrl($presetId)
    {
        $preset = $this->presets[$presetId];
        return 'https://fonts.googleapis.com/css2?family=' . $this->googleFamilies[$preset['serif']]
            . '&family=' . $this->googleFamilies[$preset['sans']] . '&display=swap';
    }
}
