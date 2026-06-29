import re
import time
import requests

base_url = "http://127.0.0.1:8000"
schedule_id = 10
seat_class = "economy"
passenger_count = 2

session = requests.Session()
tests = []

try:
    url_create = f"{base_url}/bookings/{schedule_id}/create"
    params_create = {
        "seats[]": ["E28", "E29"],
        "seat_class": seat_class,
        "passenger_count": passenger_count
    }
    response = session.get(url_create, params=params_create)
    is_success = (
        response.status_code == 200 and
        "/create" in response.url and
        ("Data Penumpang" in response.text or "Passenger Data" in response.text)
    )
    tests.append(is_success)
except Exception:
    tests.append(False)

try:
    url_create = f"{base_url}/bookings/{schedule_id}/create"
    params_create = {
        "seats[]": ["E28", "E29"],
        "seat_class": seat_class,
        "passenger_count": passenger_count
    }
    response_get = session.get(url_create, params=params_create)
    
    match = re.search(r'name="_token"\s+value="([^"]+)"', response_get.text)
    token = match.group(1) if match else ""
    
    url_store = f"{base_url}/bookings/{schedule_id}"
    payload = {
        "_token": token,
        "seat_class": seat_class,
        "passenger_count": passenger_count,
        "booking_email": "test_reliability@example.com",
        "passenger_names[]": ["Budi Santoso", "Santi Wijaya"],
        "passenger_niks[]": ["1234567890123456", "1234567890123457"],
        "passenger_dobs[]": ["1990-01-01", "1992-02-02"],
        "passenger_phones[]": ["081234567890", "081234567891"],
        "passenger_seats[]": ["E28", "E29"]
    }
    
    response_post = session.post(url_store, data=payload)
    is_booked = "/payment" in response_post.url
    
    url_seats = f"{base_url}/bookings/{schedule_id}/seats"
    params_seats = {
        "seat_class": seat_class,
        "passenger_count": passenger_count
    }
    response_seats = session.get(url_seats, params=params_seats)
    
    e28_occupied = 'value="E28"' not in response_seats.text
    e29_occupied = 'value="E29"' not in response_seats.text
    
    tests.append(is_booked and e28_occupied and e29_occupied)
except Exception:
    tests.append(False)

try:
    url_create = f"{base_url}/bookings/{schedule_id}/create"
    params_create = {
        "seats[]": ["E28", "E29"],
        "seat_class": seat_class,
        "passenger_count": passenger_count
    }
    response = session.get(url_create, params=params_create)
    
    is_failed_as_expected = (
        len(response.history) > 0 and
        "/seats" in response.url and
        ("sudah dipesan" in response.text or "already booked" in response.text or "Satu atau lebih" in response.text)
    )
    tests.append(is_failed_as_expected)
except Exception:
    tests.append(False)

try:
    url_create = f"{base_url}/bookings/{schedule_id}/create"
    params_create = {
        "seats[]": ["E30"],
        "seat_class": seat_class,
        "passenger_count": passenger_count
    }
    response = session.get(url_create, params=params_create)
    is_invalid_blocked = (
        len(response.history) > 0 and
        "/seats" in response.url and
        ("pilih kursi" in response.text or "choose seats" in response.text or "Silakan pilih" in response.text)
    )
    tests.append(is_invalid_blocked)
except Exception:
    tests.append(False)

total_test = len(tests)
success_test = sum(1 for t in tests if t is True)
failed_test = total_test - success_test
success_rate = (success_test / total_test) * 100
failure_rate = (failed_test / total_test) * 100

print("RELIABILITY TEST")
print(f"Total test : {total_test}")
print(f"Test berhasil : {success_test}")
print(f"Test gagal : {failed_test}")
print(f"Success rate : {success_rate:.2f}%")
print(f"Failure rate : {failure_rate:.2f}%")
