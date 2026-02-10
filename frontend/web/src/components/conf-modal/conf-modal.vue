<template>
    <div class="conf-modal">
    <div id="cookieConsent" v-if="showConsent">
        Этот веб-сайт использует куки, чтобы улучшить ваш пользовательский опыт. 
        Посмотрите нашу 
        <a href="/company/privacy-policy">Политику конфиденциальности</a> и <a href="/company/popd">Политику о обработке персональных данных</a>, чтобы узнать больше.
        <button @click="acceptCookies">Принимаю</button>
    </div>
    </div>
</template>

<script>
export default {
    name: "conf-modal",
    data() {
        return {
            showConsent: false,
        };
    },
    mounted() {
        if (!this.getCookie('cookiesAccepted')) {
            this.showConsent = true;
        }
    },
    methods: {
        acceptCookies() {
            this.setCookie('cookiesAccepted', 'true', 30); // 30 дней
            this.showConsent = false;
        },
        setCookie(name, value, days) {
            const expires = new Date();
            expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
            document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
        },
        getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
            return null;
        },
    },
};
</script>

<style>
#cookieConsent {
    position: fixed;
    bottom: 17px;
    left: auto;
    background-color: #f1f1f1;
    padding: 5px;
    border: 1px solid #ccc;
    box-shadow: 0 2px 5px #5f7381;
    z-index: 1000;
    border-radius: 5px;
    margin-right: 10px;
}
#cookieConsent button {
    display: inline-block;
    margin: 10px;
    cursor: pointer;
    padding: 5px;
}
#cookieConsent a {
    color: #5f7381;
}
</style>