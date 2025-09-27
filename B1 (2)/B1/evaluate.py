import requests
import json
from prompts import get_system_message

# Read input.json
with open('input.json', 'r', encoding='utf-8') as f:
    input_data = json.load(f)

template_letter = input_data['template_letter']
student_text = input_data['student_text']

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
    
    # Use a shorter timeout to avoid PHP timeout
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

print(f"Final status code: {response.status_code if 'response' in locals() else 'N/A'}")

# Save the response to a JSON file for PHP to read
with open('evaluation_output.json', 'w', encoding='utf-8') as f:
    json.dump(result, f, ensure_ascii=False, indent=2)