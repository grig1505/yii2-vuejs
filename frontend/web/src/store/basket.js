
export const state = () => ({
  basket: [],
})

export const mutations = {
  setBasket(state, basket) {
    state.basket = basket
  },
  addProductToBasket(state, product) {
    
    //let found = state.cart.find(prod => prod.id == product.id)
    //if(found){
    //console.log("Продукт уже в корзине: " + product)
    //}else{
    state.basket.push(product)
    //}
  },
  removeProductFromBasket(state, productIndex) {
    state.basket = state.basket.filter((product, index) => index !== productIndex)
  },
}

export const actions = {
  addProductToBasket({ commit, state }, product, type) {
    commit('addProductToBasket', product, type)
    localStorage.setItem('basket', JSON.stringify(state.basket, type))
  },
  removeProductFromBasket({ commit, state }, product) {
    commit('removeProductFromBasket', product)
    localStorage.setItem('basket', JSON.stringify(state.basket))
  },

}
