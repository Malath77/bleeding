import torch
import torch.nn as nn
from torchvision import transforms
from PIL import Image
import warnings
import time
import mysql.connector


class BrainCTModel(nn.Module):
    def _init_(self):
        super(BrainCTModel, self)._init_()
        self.features = nn.Sequential(
            # model.0
            nn.Conv2d(1, 64, kernel_size=3, padding=1),
            nn.ReLU(),

            # model.2
            nn.Conv2d(64, 256, kernel_size=3, padding=1),
            nn.ReLU(),

            # model.4
            nn.Conv2d(256, 64, kernel_size=3, padding=1),
            nn.ReLU(),

            nn.Flatten()
        )

        self.classifier = nn.Sequential(
            # model.7
            nn.Linear(3041536, 64),  # سيتم تعديل هذا تلقائياً
            nn.ReLU(),

            # model.8
            nn.Linear(64, 64),
            nn.ReLU(),

            # model.9
            nn.Linear(64, 2)
        )

    def forward(self, x):
        x = self.features(x)
        x = self.classifier(x)
        return x

# 2. تهيئة النموذج وتحميل الأوزان
def load_model(weights_path):
    model = BrainCTModel()

    # تحميل الأوزان مع تصحيح أي مشاكل
    state_dict = torch.load(weights_path, map_location='cpu')

    # تعديل تلقائي لأبعاد الطبقة الخطية الأولى
    with torch.no_grad():
        test_input = torch.randn(1, 1, 256, 256)  # حجم افتراضي (سيتم تعديله)
        features = model.features(test_input)
        flattened_size = features.shape[1]

        if model.classifier[0].in_features != flattened_size:
            warnings.warn(f"تعديل أبعاد الطبقة الخطية من {model.classifier[0].in_features} إلى {flattened_size}")
            model.classifier[0] = nn.Linear(flattened_size, 64)

    model.load_state_dict(state_dict, strict=False)
    model.eval()
    return model

# 3. تحضير تحويلات الصورة
def get_transform():
    return transforms.Compose([
        transforms.Grayscale(num_output_channels=1),  # تحويل إلى صورة رمادية
        transforms.Resize((256, 256)),  # حجم الصورة المتوقع
        transforms.ToTensor(),
        transforms.Normalize(mean=[0.5], std=[0.5])  # تطبيع للصور الرمادية
    ])
# 4. وظيفة التنبؤ
def predict(image_path, model, transform):
    img = Image.open(image_path)
    img_tensor = transform(img).unsqueeze(0)

    with torch.no_grad():
        outputs = model(img_tensor)
        _, predicted = torch.max(outputs, 1)
        probabilities = torch.softmax(outputs, dim=1)

    return predicted.item(), probabilities.squeeze().tolist()


def process_and_predict(image_path):
    model = load_model('model_weights.pth')

    transform = get_transform()
    prediction, probs = predict(image_path, model, transform)
    classes = ['No Hemorrhage', 'Hemorrhage']
    return classes[prediction]


def get_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="bleed_db"
    )

def fetch_data():
    connection = get_connection()
    cursor = connection.cursor()
    query = "SELECT id, link FROM images WHERE status = 0"
    cursor.execute(query)
    results = cursor.fetchall()
    cursor.close()
    connection.close()
    return results

def update_answer(id, result):
    connection = get_connection()
    cursor = connection.cursor()
    query = "UPDATE images SET result = %s, status = 1 WHERE id = %s"
    cursor.execute(query, (str(result), id))
    connection.commit()
    cursor.close()
    connection.close()





#pth = "C:\\xampp\\htdocs\\bleeding\\public\\xary_images\\"
while True:
    try:
        images = fetch_data()
        for id, link in images:
            if not link:  # إذا كان مسار الصورة فارغاً
                update_answer(id, "Error: Empty image path")
                continue
            #link = pth +  image_path
            result = process_and_predict(link)
            update_answer(id, result)
    except Exception as e:
        print(f"Error in main loop: {e}")
    time.sleep(3)
