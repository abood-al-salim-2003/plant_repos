import collections
import collections.abc
collections.Mapping = collections.abc.Mapping

from experta import *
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

# ✅ اختيار النظام المناسب حسب النبات
engines = {
    1: ("تفاح", AppleRules),
    2: ("كرز", CherryRules),
    3: ("عنب", GrapeRules),
    4: ("طماطم", TomatoRules),
    5: ("بطاطا", PotatoRules),
    6: ("حمضيات", CitrusRules),
    7: ("كوسا", ZucchiniRules),
    8: ("باذنجان", EggplantRules),
    9: ("البصل", OnionRules),
    10: ("الثوم", GarlicRules),
}

# جميع الأعراض حسب النبات المختار
from symptom_data import symptoms_by_crop


if __name__ == "__main__":
    while True:
        print("\n🌿 اختر نوع النبات:")
        for key, (name, _) in engines.items():
            print(f"{key}. {name}")
        print(f"{len(engines) + 1}. إنهاء البرنامج")

        try:
            crop_choice = int(input("\n🔢 أدخل رقم النبات: "))
        except ValueError:
            print("❌ إدخال غير صالح. يرجى إدخال رقم.")
            continue

        if crop_choice == len(engines) + 1:
            print("👋 تم إنهاء البرنامج.")
            break

        if crop_choice not in engines:
            print("❌ رقم غير صالح. حاول مرة أخرى.")
            continue

        crop_name, EngineClass = engines[crop_choice]
        engine = EngineClass()
        engine.reset()

        symptoms = symptoms_by_crop[crop_name]

        print(f"\n🔍 اختر الأعراض التي تلاحظها على {crop_name} من القائمة التالية:")
        for i, symptom in enumerate(symptoms):
            print(f"{i + 1}. {symptom}")

        selected_indices = input("\n📌 أدخل أرقام الأعراض الموجودة (مفصولة بفاصلة): ")
        indices = [int(i.strip()) - 1 for i in selected_indices.split(',') if
                   i.strip().isdigit() and 0 < int(i.strip()) <= len(symptoms)]

        for idx in indices:
            try:
                cf = int(input(f"📈 أدخل درجة التأكد (0-100) لعرض '{symptoms[idx]}': "))
                if 0 <= cf <= 100:
                    engine.declare(Symptom(name=symptoms[idx], cf=cf))
            except:
                print("⚠️ إدخال غير صالح، تم تجاهل العرض.")

        engine.run()

        # سؤال المستخدم بعد التشخيص
        while True:
            choice = input("\n🔁 هل تريد تشخيص مرض آخر؟ (نعم / لا): ").strip().lower()
            if choice in ['لا', 'no', 'n']:
                print("👋 تم إنهاء البرنامج.")
                exit()
            elif choice in ['نعم', 'yes', 'y']:
                print("🔄 إعادة التشخيص...")
                break
            else:
                print("❌ الرد غير مفهوم. يرجى الإجابة بـ 'نعم' أو 'لا'.")