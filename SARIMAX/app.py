from flask import Flask, request, jsonify
import Controller
import pandas as pd
import os
import glob

# Initialize the Controller
controller = Controller.Controller()

app = Flask(__name__)

def clear_charts(product_id):
    """Clear previous chart images for the given product ID."""
    chart_path = f"./Assets/Chart/{product_id}_*.png"  # Adjust path as needed
    for chart_file in glob.glob(chart_path):
        os.remove(chart_file)

@app.route("/", methods=["POST"])
def home():
    try:
        controller.test()
        return "API is running at localhost:3333", 200
    except Exception as e:
        print(f"Error: {e}")
        return jsonify({"error": str(e)}), 500

@app.route("/api/SARIMAX/<quest>", methods=["POST"])
def predict(quest):
    try:
        res = controller.getAns(quest)
        return jsonify({"result": res}), 200
    except Exception as e:
        print(f"Error: {e}")
        return jsonify({"error": str(e)}), 500

@app.route("/api/SARIMAX/", methods=["POST"])
def predictFromPeriod():
    try:
        product_id = request.json.get("product_id")  # Get product ID from JSON payload
        current_date = request.json.get("current_date")  # Get current date in "MM-YYYY" format
        forecast_months = request.json.get("forecast_months")  # Get forecast months from JSON payload

        if not product_id or not current_date or not forecast_months:
            return jsonify({"error": "Missing required fields: product_id, current_date, forecast_months"}), 400

        # Clear previous charts for this product ID
        clear_charts(product_id)

        # Convert current_date from "MM-YYYY" to datetime
        startdate = pd.to_datetime(f"{current_date}-01", format='%m-%Y-%d')
        enddate = startdate + pd.DateOffset(months=forecast_months)

        # Get predictions from the controller
        res = controller.getPreFromPeriod(startdate.strftime('%Y-%m-%d'), enddate.strftime('%Y-%m-%d'))

        # Return result for the specific product ID
        return jsonify(res.get(str(product_id), {})), 200  # Return JSON response
    except Exception as e:
        print(f"Error: {e}")
        return jsonify({"error": str(e)}), 500

if __name__ == "__main__":
    try:
        app.run(debug=True, port=3333)
    except Exception as e:
        print(f"Error: {e}")
