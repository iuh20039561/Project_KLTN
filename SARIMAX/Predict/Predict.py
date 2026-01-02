import glob
import os
import pickle
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
import logging

logging.basicConfig(level=logging.INFO)

class Predict:
    def __init__(self):
        # Load model from local directory
        self.fitted_models = {}
        for prod_id in range(1, 41):  # Assuming product IDs from 1 to 40
            try:
                model_path = f"./Assets/Model/ARIMA_model_{prod_id}.pkl"
                self.fitted_models[str(prod_id)] = pickle.load(open(model_path, "rb"))
            except Exception as e:
                logging.error(f"Error loading model for product ID {prod_id}: {e}")

        # Additional attributes
        self.name = "SARIMAX"
        self.version = 0  # Increment version if necessary
        self.startdate = None
        self.enddate = None

    def generate(self, message, prod_id):
        if str(prod_id) not in self.fitted_models:
            logging.error(f"Product ID {prod_id} not found.")
            return None
        
        model = self.fitted_models[str(prod_id)]
        try:
            result = round(model.predict(start=message, end=message).values[0])
            return result
        except Exception as e:
            logging.error(f"Error generating prediction for product ID {prod_id}: {e}")
            return None

    def getPreFromPeriod(self, startdate, enddate):
        self.startdate = startdate
        self.enddate = enddate

        # Clear previous charts
        self.clear_charts()

        all_results = {}
        for prod_id, model in self.fitted_models.items():
            try:
                resultPre = model.predict(start=self.startdate, end=self.enddate)
                resultPre = {
                    str(date).split()[0]: round(value) for date, value in resultPre.items()
                }
                all_results[prod_id] = pd.Series(resultPre).to_json()
                self.createChart(model, prod_id)
            except Exception as e:
                logging.error(f"Error predicting for product ID {prod_id}: {e}")

        return all_results

    def createChart(self, model, prod_id):
        logging.info(f"[+] Creating Chart for Product ID: {prod_id}")

        id = np.random.randint(0, 1000)
        # Set the figure size (width, height) in inches
        fig, ax = plt.subplots(figsize=(12, 6))  # Adjust size here

        # Generate predictions and extract dates
        forecast = model.predict(start=self.startdate, end=self.enddate)
        forecast_dates = pd.date_range(start=self.startdate, periods=len(forecast), freq='M')

        # Plot the forecast
        ax.plot(forecast_dates, forecast, label='Forecast')
        ax.set_title(f"Prediction for Product {prod_id}")
        ax.set_xlabel("Date")
        ax.set_ylabel("Value")
        ax.legend()

        # Format x-axis to show only month and year
        ax.xaxis.set_major_formatter(plt.matplotlib.dates.DateFormatter('%b %Y'))
        fig.autofmt_xdate()  # Rotate date labels for better readability

        os.makedirs("./Assets/Chart", exist_ok=True)  # Ensure the directory exists
        chart_path = f"./Assets/Chart/{prod_id}_{id}.png"
        fig.savefig(chart_path)
        plt.close(fig)  # Close the figure to avoid display in interactive environments
        logging.info(f"[+] Saved Chart at: {chart_path}")

    def clear_charts(self):
        """Clear existing chart images."""
        chart_path = "./Assets/Chart/*"  # Path to the chart directory
        files = glob.glob(chart_path)
        for f in files:
            try:
                os.remove(f)
                logging.info(f"Removed old chart file: {f}")
            except Exception as e:
                logging.error(f"Error removing file {f}: {e}")
