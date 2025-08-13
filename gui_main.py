import collections
import collections.abc
collections.Mapping = collections.abc.Mapping

from experta import *
import customtkinter as ctk
from tkinter import messagebox
import tkinter as tk

# استيراد القواعد
from cherry_rules import CherryRules
from apple_rules import AppleRules
from grape_rules import GrapeRules
from tomato_rules import TomatoRules
from core import Symptom
from Potato_rules import PotatoRules
from citrus_rules import CitrusRules
from zucchini_rules import ZucchiniRules
from eggplant_rules import EggplantRules
from onion_rules import OnionRules
from garlic_rules import GarlicRules
from symptom_data import symptoms_by_crop

# إعداد الشكل العام
ctk.set_appearance_mode("dark")
ctk.set_default_color_theme("green")

# المحركات
engines = {
    "تفاح": AppleRules,
    "كرز": CherryRules,
    "عنب": GrapeRules,
    "طماطم": TomatoRules,
    "بطاطا": PotatoRules,
    "حمضيات": CitrusRules,
    "كوسا": ZucchiniRules,
    "باذنجان": EggplantRules,
    "البصل": OnionRules,
    "الثوم": GarlicRules,
}


class KBS_GUI(ctk.CTk):
    def __init__(self):
        super().__init__()

        self.title("🌿 نظام خبير لتشخيص أمراض النباتات")
        self.geometry("1050x780")
        self.selected_crop = ctk.StringVar(value="اختر نوع النبات")
        self.symptom_widgets = []
        self.symptom_entries = {}

        # ===== عنوان رئيسي =====
        ctk.CTkLabel(self, text="🌾 نظام خبير لتشخيص أمراض النباتات", font=("Arial", 28, "bold")).pack(pady=20)

        # ===== اختيار نوع النبات =====
        crop_frame = ctk.CTkFrame(self)
        crop_frame.pack(pady=10)
        ctk.CTkLabel(crop_frame, text="اختر نوع النبات:", font=("Arial", 18)).pack(side="left", padx=10)
        self.crop_menu = ctk.CTkOptionMenu(crop_frame, values=list(engines.keys()),
                                           variable=self.selected_crop,
                                           command=self.update_symptoms,
                                           width=200, height=35)
        self.crop_menu.pack(side="left", padx=10)

        # ===== إطار الأعراض =====
        symptom_section = ctk.CTkFrame(self)
        symptom_section.pack(pady=15, fill="x", padx=20)

        ctk.CTkLabel(symptom_section, text="🩺 الأعراض:", font=("Arial", 20, "bold")).pack(pady=5)

        self.symptom_frame = ctk.CTkScrollableFrame(symptom_section, width=950, height=300)
        self.symptom_frame.pack(pady=5)

        # ===== زر التشخيص =====
        ctk.CTkButton(self, text="🔍 تشخيص المرض", command=self.run_diagnosis,
                      font=("Arial", 18), width=200, height=40).pack(pady=20)

        # ===== أزرار التحكم =====
        button_frame = ctk.CTkFrame(self)
        button_frame.pack(pady=10)

        self.reset_button = ctk.CTkButton(button_frame, text="🔁 تشخيص مرة أخرى", command=self.reset_gui,
                                          state="disabled", font=("Arial", 14), width=160)
        self.reset_button.pack(side="left", padx=20)

        exit_button = ctk.CTkButton(button_frame, text="❌ إنهاء البرنامج", command=self.destroy,
                                    font=("Arial", 14), width=160)
        exit_button.pack(side="right", padx=20)

        # ===== إطار النتائج =====
        result_frame = ctk.CTkFrame(self)
        result_frame.pack(pady=20, padx=20, expand=True, fill="both")  # ← ضروري

        ctk.CTkLabel(result_frame, text="📋 نتيجة التشخيص:", font=("Arial", 20, "bold")).pack(pady=5)

        self.result_box = tk.Text(result_frame, width=110, height=30, wrap="word",
                                  font=("Arial", 14), padx=10, pady=10)
        self.result_box.pack(expand=True, fill="both")

        self.result_box.tag_configure("right", justify="right")
        self.grid_rowconfigure(0, weight=1)
        self.grid_columnconfigure(0, weight=1)

    def update_symptoms(self, crop_name):
        for widget in self.symptom_widgets:
            widget.destroy()
        self.symptom_widgets.clear()
        self.symptom_entries.clear()

        for symptom in symptoms_by_crop.get(crop_name, []):
            frame = ctk.CTkFrame(self.symptom_frame)
            frame.pack(fill="x", pady=4, padx=10)

            cb = ctk.CTkCheckBox(frame, text=symptom)
            cb.pack(side="right", padx=8, fill="x", expand=True)

            slider = ctk.CTkSlider(frame, from_=0, to=100, number_of_steps=100, width=150)
            slider.set(0)
            slider.pack(side="left", padx=8)

            value_label = ctk.CTkLabel(frame, text="0", width=30)
            value_label.pack(side="left")

            # تحديث قيمة اللابل عند تحريك السلايدر
            def update_label(value, label=value_label):
                label.configure(text=str(int(value)))

            slider.configure(command=update_label)

            self.symptom_widgets.append(frame)
            self.symptom_entries[cb] = slider

    def run_diagnosis(self):
        crop_name = self.selected_crop.get()
        if crop_name not in engines:
            messagebox.showwarning("تحذير", "يرجى اختيار نوع النبات أولًا")
            return

        engine_class = engines[crop_name]
        engine = engine_class()
        engine.reset()

        any_declared = False

        for cb, entry in self.symptom_entries.items():
            if cb.get() == 1:
                try:
                    cf = int(entry.get())
                    if 0 <= cf <= 100:
                        engine.declare(Symptom(name=cb.cget("text"), cf=cf))
                        any_declared = True
                except:
                    continue

        if not any_declared:
            messagebox.showinfo("معلومات", "لم يتم اختيار أي عرض مع درجة التأكد.")
            return

        import io, sys
        old_stdout = sys.stdout
        sys.stdout = mystdout = io.StringIO()
        engine.run()
        sys.stdout = old_stdout

        result = mystdout.getvalue()
        self.result_box.delete("1.0", "end")
        self.result_box.insert("end", result, "right")
        self.reset_button.configure(state="normal")

    def reset_gui(self):
        for cb, slider in self.symptom_entries.items():
            cb.deselect()
            slider.set(0)  # ← هذا هو الصحيح بدل delete
        self.result_box.delete("1.0", "end")
        self.reset_button.configure(state="disabled")


if __name__ == "__main__":
    app = KBS_GUI()
    app.mainloop()
