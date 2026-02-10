import {cookiesService} from "./cookies-service"

export default  function(text) {
  var lang = cookiesService.gelLanguage()
  if(lang=='ru'){
    return text
  }else{
    var newText =  text.replace(/([а-яё])|([\s_-])|([^a-z\d])/gi,
      function(all, ch, space, words, i) {

        if (space || words) {
          return ' '
        }
        var code = ch.charCodeAt(0),
          index = code == 1025 || code == 1105 ? 0 :
            code > 1071 ? code - 1071 : code - 1039,
          t = ['yo', 'a', 'b', 'v', 'g', 'd', 'e', 'zh',
            'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p',
            'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh',
            'shch', '', 'y', '', 'e', 'yu', 'ya',
          ]
        return t[index]
      })

    var array = newText.split(' ')
    var string = ''
    array.forEach((word)=>{
      string +=' ' +word[0].toUpperCase() + word.slice(1)

    })
    return string.trim()
  }

}
