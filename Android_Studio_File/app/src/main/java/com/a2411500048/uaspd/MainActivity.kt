package com.a2411500048.uaspd

import android.content.Intent
import android.os.Bundle
import android.widget.*
import androidx.appcompat.app.AppCompatActivity

class MainActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        val edtEmail    = findViewById<EditText>(R.id.edtEmail)
        val edtPassword = findViewById<EditText>(R.id.edtPassword)
        val btnLogin    = findViewById<Button>(R.id.btnLogin)
        val txtRegister = findViewById<TextView>(R.id.txtRegister)

        // TERIMA DARI REGISTER
        intent.getStringExtra("username")?.let {
            edtEmail.setText(it)
        }

        btnLogin.setOnClickListener {
            val username = edtEmail.text.toString()
            val password = edtPassword.text.toString()

            if (username.isEmpty() || password.isEmpty()) {
                toast("Isi username & password")
                return@setOnClickListener
            }

            if (UserStore.validateLogin(username, password)) {
                toast("Login berhasil ✅")
                val intent = Intent(this, HomePage::class.java)
                startActivity(intent)
                finish()
            } else {
                toast("Username atau password salah ❌")
            }
        }

        txtRegister.setOnClickListener {
            startActivity(Intent(this, Register::class.java))
        }
    }

    private fun toast(msg: String) {
        Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
    }
}
