<?php

declare(strict_types=1);

namespace RyanHellyer\DisableEmojis\Tests;

use PHPUnit\Framework\TestCase;
use RyanHellyer\DisableEmojis\EmojiModule;

class EmojiModuleTest extends TestCase
{
    private EmojiModule $module;

    protected function setUp(): void
    {
        $GLOBALS['testActions'] = [];
        $this->module = new EmojiModule();
    }

    public function testRemovesAdminEmojiHooksRegisteredAfterInit(): void
    {
        foreach ($GLOBALS['testActions']['init'][10] as $callback) {
            $callback();
        }

        add_action('admin_print_scripts', 'print_emoji_detection_script');
        add_action('admin_enqueue_scripts', 'wp_enqueue_emoji_styles');
        add_action('admin_print_styles', 'print_emoji_styles');

        foreach ($GLOBALS['testActions']['admin_init'][10] ?? [] as $callback) {
            $callback();
        }

        $this->assertSame([], $GLOBALS['testActions']['admin_print_scripts'][10]);
        $this->assertSame([], $GLOBALS['testActions']['admin_enqueue_scripts'][10]);
        $this->assertSame([], $GLOBALS['testActions']['admin_print_styles'][10]);
    }

    public function testDisableEmojisTinymceRemovesWpEmoji(): void
    {
        $plugins = ['wpemoji', 'paste', 'link'];
        $result = $this->module->disableEmojisTinymce($plugins);

        $this->assertIsArray($result);
        $this->assertNotContains('wpemoji', $result);
        $this->assertContains('paste', $result);
        $this->assertContains('link', $result);
    }

    public function testDisableEmojisTinymceWithEmptyPlugins(): void
    {
        $result = $this->module->disableEmojisTinymce([]);
        $this->assertSame([], $result);
    }

    public function testDisableEmojisTinymceWithoutWpEmoji(): void
    {
        $plugins = ['paste', 'link'];
        $result = $this->module->disableEmojisTinymce($plugins);

        $this->assertCount(2, $result);
        $this->assertSame($plugins, $result);
    }

    public function testDisableEmojisRemoveDnsPrefetchStripsEmojiUrls(): void
    {
        $urls = [
            'https://s.w.org/images/core/emoji/14.0.0/',
            'https://example.com/style.css',
        ];
        $result = $this->module->disableEmojisRemoveDnsPrefetch($urls, 'dns-prefetch');

        $this->assertCount(1, $result);
        $this->assertContains('https://example.com/style.css', $result);
        $this->assertNotContains('https://s.w.org/images/core/emoji/14.0.0/', $result);
    }

    public function testDisableEmojisRemoveDnsPrefetchSkipsNonDnsRelation(): void
    {
        $urls = ['https://s.w.org/images/core/emoji/14.0.0/'];
        $result = $this->module->disableEmojisRemoveDnsPrefetch($urls, 'preconnect');

        $this->assertCount(1, $result);
    }

    public function testDisableEmojisRemoveDnsPrefetchWithEmptyUrls(): void
    {
        $result = $this->module->disableEmojisRemoveDnsPrefetch([], 'dns-prefetch');
        $this->assertSame([], $result);
    }

    public function testDisableEmojisRemoveDnsPrefetchIsCaseSensitive(): void
    {
        $urls = ['https://S.W.ORG/images/core/emoji/14.0.0/'];
        $result = $this->module->disableEmojisRemoveDnsPrefetch($urls, 'dns-prefetch');

        $this->assertCount(1, $result);
    }

    public function testDisableEmojisRunsWithoutError(): void
    {
        $this->module->disableEmojis();

        $this->addToAssertionCount(1);
    }
}
