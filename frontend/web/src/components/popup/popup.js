 
export default {
  name: 'popup',
  data: {
    popup: {
      head: "",
      show: false,
      text: "",
    },
  },
  methods: {
    alert: function($text) {
      this.popup.head = $head
      this.popup.text = $text
      this.popup.show = true
    },
    close: function() {
      this.$emit('close')
    },
  },
   

}