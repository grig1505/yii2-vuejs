export default {
  name: 'height-transition',
  props: ['openList'],
  created() {
    if (this.openList) {
      this.$nextTick(() => {
        this.$refs.content.style.height = this.$refs.helper.offsetHeight + 'px'
      })
    }
  },
  watch: {
    'openList'() {
      if (this.openList) {
        this.$nextTick(() => {
          this.$refs.content.style.height = this.$refs.helper.offsetHeight + 'px'
        })
      } else {
        this.$refs.content.style.height = 0
      }
    },
  },
}
