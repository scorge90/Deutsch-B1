from flask import Flask, request, jsonify
from prompts import get_system_message
import requests
import json

app = Flask(__name__)

models_to_try = [
    "gemini-2.0-flash",
    "gemini-1.5-flash"
]


def evaluate_text(template_letter, student_text):
    system_prompt = get_system_message(template_letter)
    def make_api_request(model_name):
        url = f"https://generativelanguage.googleapis.com/v1beta/models/{model_name}:generateContent"
        headers = {
            "Content-Type": "application/json",
            "X-goog-api-key": "AIzaSyCPlPZmuXZpt3nKVB1QuytS1xe7YEb3OMc"
        }
        data = {
            "contents": [
                {
                    "parts": [
                        {"text": system_prompt},
                        {"text": student_text}
                    ]
                }
            ]
        }
        response = requests.post(url, headers=headers, data=json.dumps(data, ensure_ascii=False), timeout=15)
        return response

    success = False
    last_error = None
    result = None
    for model in models_to_try:
        try:
            response = make_api_request(model)
            if response.status_code == 200:
                result = response.json()
                success = True
                break
            elif response.status_code == 503:
                last_error = response.json()
                continue
            else:
                last_error = response.json()
                continue
        except requests.exceptions.Timeout:
            last_error = {"error": {"message": "Request timeout"}}
            continue
        except Exception as e:
            last_error = {"error": {"message": str(e)}}
            continue
    if not success:
        result = last_error if last_error else {"error": {"message": "Unknown error"}}
    return result

@app.route('/evaluate', methods=['POST']) # ovo je u pitanju app route za evaluaciju teksta od strane korisnika
def evaluate():
    data = request.get_json()
    template_letter = data.get('template_letter', '')
    student_text = data.get('student_text', '')
    result = evaluate_text(template_letter, student_text)
    return jsonify(result)

if __name__ == '__main__':
    app.run(debug=True) 
    