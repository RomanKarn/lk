<?php
require_once __DIR__ . '/../vendor/autoload.php';

use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Page;

class ChangeMoh
{
    private string $portal = 'https://retel.bitrix24.ru/telephony/';
    private string $login = 's.gr@smart-sale.moscow';
    private string $password = '6Ba-A7a-L9C-mfm';

    public function run(): void
    {
        $factory = new BrowserFactory('/usr/bin/google-chrome');

        $browser = $factory->createBrowser([
            'headless' => false,
            'noSandbox' => true,
            'disableGpu' => true,
            'disableDevShmUsage' => true,
            'connectionDelay' => 0.8,
            'debugLogger' => 'php://stdout',
            'ignoreCertificateErrors' => true,
            'userDataDir' => '/tmp/chrome-user-data', // null для инкогнито, --incognito в customFlags
            'customFlags' => [
                '--no-sandbox',
                '--disable-dev-shm-usage',
                '--disable-gpu',
                '--headless=new',
                '--window-size=1920,1080',
                '--disable-blink-features=AutomationControlled',
                '--user-agent=Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',

            ]
        ]);

        $page = $browser->createPage();

        $page->navigate($this->portal)->waitForNavigation(Page::NETWORK_IDLE);

        sleep(5);

        if ($this->isLoggerPage($page)) {
            echo 'Нужно ввести логин и пароль';
            $this->logging($page);
        }

        echo 'Мы в битрикс';

        $page->navigate("https://retel.bitrix24.ru/telephony/edit.php?ID=1&IFRAME=Y&IFRAME_TYPE=SIDE_SLIDER")->waitForNavigation(Page::NETWORK_IDLE);
        sleep(5);

        $screenshot = $page->screenshot([
            'format' => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ . '/some/place/file11.jpg');

        $result = $page->evaluate("
        (function() {                
                // 1. Ищем левый сайд-панель
                const leftPanel = document.querySelector('#sidepanelMenu');
                if (!leftPanel) {
                    return { found: false, clicked: false, error: 'Левый сайд-панель (#left-panel) не найден' };
                }
        
                const items = leftPanel.querySelectorAll('.ui-sidepanel-menu-item');
                for (let item of items) {
                    const textEl = item.querySelector('.ui-sidepanel-menu-link-text');
                   if (textEl && textEl.textContent.trim() === 'Мелодии') {
                        item.scrollIntoView({ block: 'center', behavior: 'smooth' });
                        
                        const link = item.querySelector('.ui-sidepanel-menu-link');
                        if (link) {
                            link.click();
                            return { found: true, clicked: true, success: true };
                        } else {
                            // Если нет явной ссылки — кликаем по самому item
                            item.click();
                            return { found: true, clicked: true, success: true };
                        }
             
                    }
                }
                
            })();
        ")->getReturnValue();

        sleep(5);

        $screenshot = $page->screenshot([
            'format' => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ . '/some/place/file22.jpg');

        $elem = $page->dom()->querySelector('.voximplant-audio-player-btn');
        $elem->click();
        sleep(5);

        $screenshot = $page->screenshot([
            'format' => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ . '/some/place/file3.jpg');

        $input = $page->dom()->querySelector('#file_input_wait');
        $input->sendFile(__DIR__ . '/fileMusic.mp3');

        sleep(5);

        $screenshot = $page->screenshot([
            'format' => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ . '/some/place/file4.jpg');

        $elem = $page->dom()->querySelector('#ui-button-panel-save');
        $elem->click();
        sleep(20);
        $screenshot = $page->screenshot([
            'format' => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ . '/some/place/file5.jpg');
        exit;
        sleep(20);
        $result = $page->evaluate("
        (function() {
            const iframe = document.querySelector('iframe');
            if (!iframe || !iframe.contentDocument) return { error: 'iframe не найден или недоступен' };

            const doc = iframe.contentDocument;
            const items = doc.querySelectorAll('.voximplant-connected-ats-item');
            
            const r = { total: items.length, names: [], found: false, clicked: false };

            for (let el of items) {
                const nameEl = el.querySelector('.voximplant-connected-ats-name');
                const name = nameEl ? nameEl.textContent.trim() : '';
                r.names.push(name);

                if (name === 'Спейстел') {
                    r.found = true;
                    const btn = el.querySelector('.ui-btn-light-border');
                    if (btn && btn.textContent.trim() === 'Настроить подключение') {
                        btn.scrollIntoView({block: 'center'});
 
                       setTimeout(() => {
                        btn.click();
                            console.log('КЛИК ПО СПЕЙСТЕЛ ВЫПОЛНЕН!');
                        }, 3000);
                        
                        r.clicked = true;
                    }
                }
            }
            return r;
        })();
    ")->getReturnValue();

        sleep(10);

        $screenshot = $page->screenshot([
            'format'  => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ .'/some/place/file3.jpg');

        $result = $page->evaluate("
    (function() {
        // Ждём появления хотя бы одного iframe (на случай асинхронной подгрузки)
        const iframe = document.querySelector('iframe');
        if (!iframe) {
            return { 
                step: 'iframe_search',
                found: false, 
                error: 'iframe вообще не найден на странице' 
            };
        }

        // Ждём, пока iframe загрузится и будет доступен contentDocument
        if (!iframe.contentDocument || !iframe.contentWindow) {
            return { 
                step: 'iframe_access',
                iframeSrc: iframe.src || 'src отсутствует',
                readyState: iframe.contentDocument ? iframe.contentDocument.readyState : 'нет contentDocument',
                error: 'iframe найден, но contentDocument недоступен (возможно, cross-origin или ещё не загружен)'
            };
        }

        const doc = iframe.contentDocument;
        const win = iframe.contentWindow;

        // Основная информация об iframe
        const info = {
            step: 'success',
            iframeSrc: iframe.src || 'data-url или без src',
            iframeId: iframe.id || 'без id',
            iframeClass: iframe.className || 'без класса',
            title: doc.title || 'без title',
            url: win.location.href,
            bodyClasses: doc.body.className,
            bodyInnerHTML_length: doc.body.innerHTML.length,
            leftPanelExists: !!doc.querySelector('#left-panel'),
            sidepanelMenuExists: !!doc.querySelector('#sidepanelMenu'),
            melodiesInIframe: !!doc.querySelector('a[data-page=\"melodies\"]'),
            allMenuItemsCount: doc.querySelectorAll('a[data-role=\"menu-item\"]').length,
            visibleTextItems: []
        };

        // Соберём видимый текст всех пунктов меню внутри iframe (если они есть)
        const items = doc.querySelectorAll('.ui-sidepanel-menu-link-text');
        items.forEach(el => {
            const text = el.textContent.trim();
            if (text) info.visibleTextItems.push(text);
        });

        return info;
    })();
")->getReturnValue();

// Красивый вывод результата
        echo str_repeat("≡", 100) . PHP_EOL;
        echo "ДИАГНОСТИКА iframe НА СТРАНИЦЕ ТЕЛЕФОНИИ" . PHP_EOL;
        echo str_repeat("≡", 100) . PHP_EOL;

        if (isset($result['error'])) {
            echo "ОШИБКА: " . $result['error'] . PHP_EOL;
            if (isset($result['iframeSrc'])) echo "iframe src: " . $result['iframeSrc'] . PHP_EOL;
            if (isset($result['readyState'])) echo "readyState: " . $result['readyState'] . PHP_EOL;
        } else {
            echo "iframe успешно прочитан" . PHP_EOL;
            echo "URL внутри iframe: " . $result['url'] . PHP_EOL;
            echo "src атрибут: " . $result['iframeSrc'] . PHP_EOL;
            echo "title страницы в iframe: " . $result['title'] . PHP_EOL;
            echo "Есть ли #left-panel внутри iframe: " . ($result['leftPanelExists'] ? 'ДА' : 'НЕТ') . PHP_EOL;
            echo "Есть ли меню #sidepanelMenu внутри iframe: " . ($result['sidepanelMenuExists'] ? 'ДА' : 'НЕТ') . PHP_EOL;
            echo "Есть ли пункт «Мелодии» внутри iframe: " . ($result['melodiesInIframe'] ? 'ДА' : 'НЕТ') . PHP_EOL;
            echo "Всего пунктов меню в iframe: " . $result['allMenuItemsCount'] . PHP_EOL;

            if (!empty($result['visibleTextItems'])) {
                echo PHP_EOL . "Видимые пункты меню внутри iframe:" . PHP_EOL;
                foreach ($result['visibleTextItems'] as $i => $text) {
                    echo "   " . ($i + 1) . ". {$text}" . PHP_EOL;
                }
            }
        }

        echo str_repeat("≡", 100) . PHP_EOL;
//
        $result = $page->evaluate("
        (function() {
            const iframe = document.querySelector('iframe');
            if (!iframe || !iframe.contentDocument) return { error: 'iframe не найден или недоступен' };

            const doc = iframe.contentDocument;
            
            // 1. Ищем левый сайд-панель
            const leftPanel = iframe.querySelector('.ui-page-slider-left-panel');
            if (!leftPanel) {
                return { found: false, clicked: false, error: 'Левый сайд-панель (#left-panel) не найден' };
            }
    
            // 2. Ищем меню внутри него
            const menu = leftPanel.querySelector('#sidepanelMenu');
            if (!menu) {
                return { found: false, clicked: false, error: 'Меню #sidepanelMenu не найдено внутри #left-panel' };
            }
    
            // 3. Сначала пробуем самый точный и быстрый способ — по data-page=\"melodies\"
            let melodyLink = menu.querySelector('a[data-page=\"melodies\"]');
            if (melodyLink) {
                melodyLink.scrollIntoView({ block: 'center', behavior: 'smooth' });

                return {
                    found: true,
                    clicked: true,
                    location: 'left-panel',
                    method: 'data-page= melodies',
                    element: 'a[data-page= melodies]'
                };
            }
    
            // 4. Резервный способ — по точному тексту «Мелодии»
            const items = menu.querySelectorAll('.ui-sidepanel-menu-item');
            for (let item of items) {
                const link = item.querySelector('a[data-role=\"menu-item\"]');
                const textEl = item.querySelector('.ui-sidepanel-menu-link-text');
                if (textEl && textEl.textContent.trim() === 'Мелодии' && link) {
                    link.scrollIntoView({ block: 'center', behavior: 'smooth' });

                    return {
                        found: true,
                        clicked: true,
                        location: 'left-panel',
                        method: 'по тексту',
                        element: 'Мелодии'
                    };
                }
            }
    
            return { 
                found: false, 
                clicked: false, 
                error: 'Пункт «Мелодии» не найден в #sidepanelMenu' 
            };
        })();
    ")->getReturnValue();

    echo str_repeat("=", 80) . PHP_EOL;
    echo "РЕЗУЛЬТАТ ПОИСКА «МЕЛОДИИ»" . PHP_EOL;
    echo str_repeat("=", 80) . PHP_EOL;
    echo "Найдено: " . ($result['found'] ? 'ДА' : 'НЕТ') . PHP_EOL;
    echo "Клик:    " . ($result['clicked'] ? 'ДА' : 'НЕТ') . PHP_EOL;

    if (isset($result['location'])) {
        echo "Расположение: " . $result['location'] . PHP_EOL;
    }
    if (isset($result['method'])) {
        echo "Способ поиска: " . $result['method'] . PHP_EOL;
    }
    if (isset($result['error'])) {
        echo "Ошибка: " . $result['error'] . PHP_EOL;
    }

    echo str_repeat("=", 80) . PHP_EOL;

        $screenshot = $page->screenshot([
            'format'  => 'jpeg',  // default to 'png' - possible values: 'png', 'jpeg', 'webp'
            'quality' => 80,      // only when format is 'jpeg' or 'webp' - default 100
            'optimizeForSpeed' => true // default to 'false' - Optimize image encoding for speed, not for resulting size
        ]);
        $screenshot->saveToFile(__DIR__ .'/some/place/file4.jpg');
        $browser->close();
    }

    private function isLoggerPage($page): bool
    {
        $currentUrl = $page->getCurrentUrl();
        if (str_contains($currentUrl, 'retel.bitrix24')) {
            return false;
        }
        return true;
    }

    private function logging($page)
    {
        $page->evaluate("
                const input = document.querySelector('#login') || 
                              document.querySelector('input[placeholder*=\"@\"]') ||
                              document.querySelector('input[autocomplete=\"username\"]');
                
                if (input) {
                    input.focus();
                    input.value = '{$this->login}';
                    input.dispatchEvent(new Event('input', {bubbles: true}));
                    input.dispatchEvent(new Event('change', {bubbles: true}));
                    input.dispatchEvent(new Event('keyup', {bubbles: true}));
                    console.log('Логин введён:', input.value);
                } else {
                    console.error('Поле логина не найдено!');
                }
            ");

        sleep(2);

        $page->mouse()->find('.ui-btn-success')->click();

        sleep(5);

        $page->evaluate("
                const passwordInput = document.querySelector('input[type=\"password\"]') ||
                                      document.querySelector('input.b24net-text-input__field[type=\"password\"]') ||
                                      document.querySelector('input[id^=\"ce\"][type=\"password\"]'); // id начинается с ce
            
                if (passwordInput) {
                    passwordInput.focus();
                    passwordInput.value = '{$this->password}';
                    
                    // Имитируем ввод вручную — это обязательно для Vue
                    passwordInput.dispatchEvent(new Event('input',   {bubbles: true}));
                    passwordInput.dispatchEvent(new Event('change',  {bubbles: true}));
                    passwordInput.dispatchEvent(new Event('keyup',   {bubbles: true}));
                    
                    console.log('Пароль введён');
                } else {
                    console.error('Поле пароля не найдено!');
                }
            ");

        sleep(2);

        $page->mouse()->find('.ui-btn-success')->click();


        sleep(30); // ждём редиректа в портал

    }

    private function dumpHtml($page, $step): void
    {
        try {
            $html = $page->getHtml();
            $file = "/var/www/debug_html/{$step}_" . date('Y-m-d_H-i-s') . '.html';
            @mkdir('/var/www/debug_html', 0777, true);
            file_put_contents($file, $html);
            echo "HTML: $file (" . strlen($html) . " символов)\n";
        } catch (\Throwable $e) {
            echo "HTML ошибка: " . $e->getMessage() . "\n";
        }
    }
}

(new ChangeMoh())->run();