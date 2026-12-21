<?php

namespace dokuwiki\plugin\gitbacked\test;

use DokuWikiTest;
use woolfg\dokuwiki\plugin\gitbacked\GitBackedUtil;

/**
 * Tests for GitBackedUtil
 *
 * @group plugin_gitbacked
 * @group plugins
 */
class GitBackedUtilTest extends DokuWikiTest
{
    protected $pluginsEnabled = ['gitbacked'];

    public function setUp(): void
    {
        parent::setUp();
        require_once __DIR__ . '/../loader.php';
    }

    public static function removeUserParamsProvider(): array
    {
        return [
            'default setting' => [
                '-c user.name="%user%" -c user.email="<%mail%>"',
                '',
            ],
            'empty setting' => ['', ''],
            'no placeholders' => [
                '-c core.sshCommand="ssh -i /srv/key" -c http.proxy=http://proxy:3128',
                '-c core.sshCommand="ssh -i /srv/key" -c http.proxy=http://proxy:3128',
            ],
            'mixed' => [
                '-c user.name="%user%" -c core.sshCommand=\'ssh -i /srv/key\' -c user.email="<%mail%>"',
                '-c core.sshCommand=\'ssh -i /srv/key\'',
            ],
            'placeholder in the middle of a value' => [
                '-c user.name="Wiki: %user%" --no-pager',
                '--no-pager',
            ],
        ];
    }

    /**
     * @dataProvider removeUserParamsProvider
     */
    public function testRemoveUserParams(string $params, string $expected): void
    {
        $this->assertSame($expected, GitBackedUtil::removeUserParams($params));
    }
}
