from django import template
from urllib.parse import quote

register = template.Library()

# ============================================================
# Ganti nomor WhatsApp apotek di sini (format: kode negara + nomor)
# Contoh: 628123456789 (62 = Indonesia, tanpa tanda + di depan)
APOTEK_WHATSAPP = "6287778363079"
# ============================================================

@register.filter(name='currency')
def currency(value):
    try:
        val = float(value)
        # Format with thousands separator
        formatted = f"{val:,.0f}"
        # Convert English commas to dots for Indonesian format
        return f"Rp {formatted.replace(',', '.')}"
    except (ValueError, TypeError):
        return f"Rp {value}"


@register.filter(name='whatsapp_order')
def whatsapp_order(product_name):
    """
    Menghasilkan URL WhatsApp dengan pesan pemesanan otomatis.
    Gunakan di template: {{ product.name|whatsapp_order }}
    """
    message = (
        f"Halo Admin Apotek Sehat 👋\n\n"
        f"Saya ingin memesan produk berikut:\n"
        f"🛒 *{product_name}*\n\n"
        f"Mohon info ketersediaan dan cara pembayarannya. Terima kasih!"
    )
    encoded = quote(message)
    return f"https://wa.me/{APOTEK_WHATSAPP}?text={encoded}"
