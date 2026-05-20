(function () {
    const CONFIG = {
        LOCK_KEY: '__MY_INJECTED_HEARTBEAT_V1__',
        URL: '/api/heartbeat',
        INTERVAL: 5000
    };
    if (window[CONFIG.LOCK_KEY]) {
        console.log('🛡️ 心跳程序已在运行中，本次注入已忽略。');
        return;
    }
    window[CONFIG.LOCK_KEY] = true;
    function beat() {
        const data = {
            url: location.href,
            time: Date.now()
        };
        fetch(CONFIG.URL, {
            method: 'POST',
            credentials: 'include',   // 关键
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
    }
    beat();
    setInterval(beat, CONFIG.INTERVAL);
})();