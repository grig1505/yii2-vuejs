export default {
  name: "departament",
  props:["departament"],
  methods: {
    linkStyle(link) {
      // Возвращает стиль с ссылкой на фоновое изображение для link
      if (link) {
        return { 
          backgroundImage: 'url(/departament-bg/'+link+')' 
        };
      }else{ 
        return { backgroundImage: ''};
      }
     
    }
   
  },
}
