const functions = require("firebase-functions");
const {Datastore} = require("@google-cloud/datastore");
const datastore = new Datastore();

exports.notifyAdmin = functions.https.onRequest(async (req, res) => {
  if (req.method !== "POST") {
    return res.status(405).send("Method Not Allowed");
  }

  const {latitude, longitude, timestamp, timeSpent, userId} = req.body;

  if (!latitude || !longitude || !timestamp || !timeSpent || !userId) {
    return res.status(400).send("Bad Request");
  }

  const kind = "Notification";
  const notificationKey = datastore.key([kind]);

  const entity = {
    key: notificationKey,
    data: {
      latitude,
      longitude,
      timestamp: new Date(timestamp),
      timeSpent,
      userId, // Enregistrer l'ID de l'utilisateur
      notifiedAt: new Date(),
    },
  };

  try {
    await datastore.save(entity);
    res.status(200).send("Notification sent successfully");
  } catch (error) {
    console.error("Error sending notification:", error);
    res.status(500).send("Internal Server Error");
  }
});
