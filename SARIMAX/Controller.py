import Predict
import Predict.Predict


class Controller:
    def __init__(self):
        self.predict = Predict.Predict.Predict()

    def test(self):
        self.predict.greeting()

    def getAns(self, quest):
        return self.predict.generate(quest)

    def getPreFromPeriod(self, startdate, enddate):
        return self.predict.getPreFromPeriod(startdate, enddate)
