<template>
    <div class="height-transition" ref="heightTransition">
        <div
            ref="helper"  class="helper">
            <slot />
        </div>
        <div ref="content" class="content">
            <slot />
        </div>
    </div>
</template>

<script src="./height-transition.js"></script>
<style src="./height-transition.scss" lang="scss" scoped></style>
