package com.a2411500048.uaspd

import android.content.Intent
import android.os.Bundle
import android.widget.*
import androidx.appcompat.app.AppCompatActivity

class Register : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_register)

        val edtUsername = findViewById<EditText>(R.id.edtUsername)
        val edtPassword = findViewById<EditText>(R.id.edtPassword)
        val edtConfirm  = findViewById<EditText>(R.id.edtConfirmPassword)
        val btnRegister = findViewById<Button>(R.id.btnRegister)
        val txtLogin    = findViewById<TextView>(R.id.txtLogin)

        btnRegister.setOnClickListener {
            val username = edtUsername.text.toString().trim()
            val password = edtPassword.text.toString()
            val confirm  = edtConfirm.text.toString()

            // VALIDASI
            if (username.isEmpty() || password.isEmpty() || confirm.isEmpty()) {
                toast("Semua field wajib diisi")
                return@setOnClickListener
            }

            if (password.length < 6) {
                toast("Password minimal 6 karakter")
                return@setOnClickListener
            }

            if (password != confirm) {
                toast("Password tidak sama")
                return@setOnClickListener
            }

            // SIMPAN KE ARRAY
            UserStore.addUser(username, password)

            // KIRIM KE LOGIN
            val intent = Intent(this, MainActivity::class.java)
            intent.putExtra("username", username)
            intent.putExtra("password", password)
            startActivity(intent)
            finish()
        }

        txtLogin.setOnClickListener {
            finish()
        }
    }

    private fun toast(msg: String) {
        Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
    }
}
