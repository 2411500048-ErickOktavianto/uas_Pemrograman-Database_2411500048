package com.a2411500048.uaspd

import android.app.Dialog
import android.os.Bundle
import android.text.Editable
import android.text.TextWatcher
import android.view.Window
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL

data class ListItem(
    val idBaju: Int,
    val merek: String,
    val ukuran: String,
    val stok: Int,
    val cover: String
)

class HomePage : AppCompatActivity() {

    private lateinit var listView: ListView
    private lateinit var listAdapter: ListAdapter
    private lateinit var searchEditText: EditText

    private val allItems = ArrayList<ListItem>()
    private val filteredItems = ArrayList<ListItem>()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_home_page)

        listView = findViewById(R.id.listview)
        searchEditText = findViewById(R.id.searchEditText)

        listAdapter = ListAdapter(this, filteredItems)
        listView.adapter = listAdapter

        showWelcomeDialog() // 👈 POPUP MASUK DI SINI

        fetchData()

        searchEditText.addTextChangedListener(object : TextWatcher {
            override fun afterTextChanged(s: Editable?) {}
            override fun beforeTextChanged(s: CharSequence?, start: Int, count: Int, after: Int) {}

            override fun onTextChanged(s: CharSequence?, start: Int, before: Int, count: Int) {
                filterList(s.toString())
            }
        })

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main)) { v, insets ->
            val sys = insets.getInsets(WindowInsetsCompat.Type.systemBars())
            v.setPadding(sys.left, sys.top, sys.right, sys.bottom)
            insets
        }
    }

    private fun showWelcomeDialog() {
        val dialog = Dialog(this)
        dialog.requestWindowFeature(Window.FEATURE_NO_TITLE)
        dialog.setContentView(R.layout.dialog_welcome)
        dialog.setCancelable(false)

        dialog.window?.setBackgroundDrawableResource(android.R.color.transparent)
        dialog.window?.attributes?.windowAnimations = R.style.DialogAnimation

        dialog.findViewById<Button>(R.id.btnStart).setOnClickListener {
            dialog.dismiss()
        }

        dialog.show()
    }

    private fun fetchData() {
        Thread {
            try {
                val url = URL("http://192.168.1.7/UAS_PAKREZKY/api/baju.php")
                val conn = url.openConnection() as HttpURLConnection
                conn.requestMethod = "GET"
                conn.connect()

                val response = conn.inputStream.bufferedReader().use { it.readText() }
                val json = JSONObject(response)
                val data = json.getJSONArray("data")

                val temp = ArrayList<ListItem>()

                for (i in 0 until data.length()) {
                    val o = data.getJSONObject(i)
                    temp.add(
                        ListItem(
                            idBaju = o.getInt("id_baju"),
                            merek = o.getString("merek"),
                            ukuran = o.getString("ukuran"),
                            stok = o.getInt("stok"),
                            cover = o.getString("cover")
                        )
                    )
                }

                runOnUiThread {
                    allItems.clear()
                    allItems.addAll(temp)
                    filteredItems.clear()
                    filteredItems.addAll(temp)
                    listAdapter.updateList(filteredItems)
                }

            } catch (e: Exception) {
                e.printStackTrace()
            }
        }.start()
    }

    private fun filterList(query: String) {
        val result = if (query.isEmpty()) {
            allItems
        } else {
            allItems.filter {
                it.merek.contains(query, true) ||
                        it.ukuran.contains(query, true)
            }
        }
        listAdapter.updateList(ArrayList(result))
    }
}
