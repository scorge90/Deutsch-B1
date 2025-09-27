from flask import Flask, request, jsonify
import json
import os
import requests
import time
from prompts import get_system_message

app = Flask(__name__)

def evaluate_text(template_letter, student_text):
    """Wrapper function that contains the evaluation logic from evaluate.py"""
    system_prompt = get_system_message(template_letter)
    
    # Try different models in order of preference
    models_to_try = [
        "gemini-2.0-flash",
        "gemini-1.5-flash"
    ]
    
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
    
    # Try each model until one works
    success = False
    last_error = None
    
    for model in models_to_try:
        try:
            print(f"Trying model: {model}")
            response = make_api_request(model)
            
            if response.status_code == 200:
                print(f"Success with {model}")
                result = response.json()
                success = True
                break
            elif response.status_code == 503:
                print(f"Model {model} is overloaded, trying next...")
                last_error = response.json()
                continue
            else:
                print(f"Model {model} failed with status {response.status_code}")
                last_error = response.json()
                continue
                
        except requests.exceptions.Timeout:
            print(f"Timeout with {model}, trying next...")
            last_error = {"error": {"message": "Request timeout"}}
            continue
        except Exception as e:
            print(f"Error with {model}: {e}")
            last_error = {"error": {"message": str(e)}}
            continue
    
    if not success:
        print("All models failed")
        result = last_error if last_error else {"error": {"message": "Unknown error"}}
    
    return result

@app.route('/evaluate', methods=['POST'])
def evaluate():
    try:
        data = request.get_json()
        
        # Get data from request
        template_letter = data.get('template_letter', '')
        student_text = data.get('student_text', '')
        template_key = data.get('template_key', '')
        
        # Save to input.json (same as your original process)
        input_data = {
            'template_letter': template_letter,
            'student_text': student_text,
            'template_key': template_key
        }
        
        with open('input.json', 'w', encoding='utf-8') as f:
            json.dump(input_data, f, ensure_ascii=False, indent=2)
        
        # Call the evaluation function
        result = evaluate_text(template_letter, student_text)
        
        return jsonify(result)
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/health', methods=['GET'])
def health():
    return jsonify({'status': 'ok'})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=False) 