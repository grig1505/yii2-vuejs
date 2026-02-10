<template id="popup">
    <div class="popup-container" @click="close">
     <span v-html="head"></span>
        <div class="popup-content" @click.stop>
            <slot></slot>
            <span v-html="text"></span>
            <div>
                <div @click="close">Close</div>
            </div>
        </div>
    </div>
</template>
<script scoped src="./popup.js"></script>

<style lang="scss" src="./popup.scss"></style>
