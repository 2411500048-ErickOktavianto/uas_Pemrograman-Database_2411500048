package com.a2411500048.uaspd

data class User(
    val username: String,
    val password: String
)

object UserStore {
    val users = mutableListOf<User>()

    fun addUser(username: String, password: String) {
        users.add(User(username, password))
    }

    fun validateLogin(username: String, password: String): Boolean {
        return users.any {
            it.username == username && it.password == password
        }
    }
}
