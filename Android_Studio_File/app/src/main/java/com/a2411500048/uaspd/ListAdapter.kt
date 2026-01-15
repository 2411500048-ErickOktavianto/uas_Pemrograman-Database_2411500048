package com.a2411500048.uaspd

import android.content.Context
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.*
import com.bumptech.glide.Glide

class ListAdapter(
    private val context: Context,
    private var items: MutableList<ListItem>
) : BaseAdapter() {

    override fun getCount(): Int = items.size
    override fun getItem(position: Int): Any = items[position]
    override fun getItemId(position: Int): Long = items[position].idBaju.toLong()

    override fun getView(position: Int, convertView: View?, parent: ViewGroup?): View {
        val view = convertView ?: LayoutInflater.from(context)
            .inflate(R.layout.item_list, parent, false)

        val item = items[position]

        view.findViewById<TextView>(R.id.titleTextView).text = item.merek
        view.findViewById<TextView>(R.id.authorTextView).text = "Stok : ${item.stok} | Ukuran : ${item.ukuran}"

        Glide.with(context)
            .load(item.cover)
            .into(view.findViewById(R.id.coverImageView))

        return view
    }

    fun updateList(newItems: MutableList<ListItem>) {
        items = newItems
        notifyDataSetChanged()
    }
}
